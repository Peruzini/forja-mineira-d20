#!/usr/bin/env python3
"""SPELL-06F: deterministic WordPress plugin candidate + GitHub baseline ZIPs.
Read-only. No API calls, Git pushes, merges, WP actions or deployment.
The rollback ZIP from GitHub is NOT a verified backup of installed WP files.
"""
from __future__ import annotations
import argparse
import hashlib
import json
import re
import subprocess
from pathlib import Path
from zipfile import ZIP_DEFLATED, ZipFile, ZipInfo

ROOT = Path(__file__).resolve().parents[2]
PLUGIN = "plugins/forja-mineira-guia-magias"
BASE_EXPECTED = "6c811b33ae5a6d87cd0d0fcfc5d98c503e7e84d6"
ORIGINAL_BLOBS = {
    f"{PLUGIN}/assets/css/guide-spells.css": "ee2adc87acd707e68d77ce326cb36193056143df",
    f"{PLUGIN}/assets/js/guide-spells.js": "6892a172aa4d847f294fba1f0c6431d6121008a8",
    f"{PLUGIN}/templates/guide-spells.php": "0e1df4280f0448c475e15d13155811250e007ec0",
    f"{PLUGIN}/forja-mineira-guia-magias.php": "b29a7d99dcff198987e6d2f9966fcbd21c26edfc",
}
CANDIDATE_BLOBS = {
    f"{PLUGIN}/assets/css/guide-spells.css": "7c8a9ccf41de5731ecf22b88bdebf7ad7aa22be3",
    f"{PLUGIN}/assets/js/guide-spells.js": "1c98c873d2739da27f2320688392c7f76b28515c",
    f"{PLUGIN}/templates/guide-spells.php": "5b853bd66904d0f9d87231b96284642f05f33501",
    # PHP entrypoint is 1.0.10 in candidate.
    f"{PLUGIN}/forja-mineira-guia-magias.php": "3511c957c9dc4c82071421cd647f95707272129d",
}
EXPECTED_CHANGED = set(ORIGINAL_BLOBS)

def cmd(*args):
    return subprocess.check_output(["git", *args], cwd=ROOT)
def get(ref,path):
    return cmd("show",f"{ref}:{path}")
def files_at(ref):
    return [p for p in cmd("ls-tree","-r","--name-only",ref,"--",PLUGIN).decode().splitlines() if p.startswith(PLUGIN+"/")]
def blob_sha(b):
    return hashlib.sha1(b"blob " + str(len(b)).encode() + b"\0" + b).hexdigest()
def verify(condition, label):
    if not condition:
        raise SystemExit("SPELL-06F PREFLIGHT FAIL: "+label)
def extracted_spells(data):
    m=re.match(rb"const SPELLS = (\[.*?\]);\r?\n", data, re.DOTALL)
    verify(bool(m),"missing SPELLS literal")
    # Bounded by the literal before FILTERS, not an arbitrary free-form source.
    verify(b"\nconst FILTERS =" in data,"missing FILTERS")
    try: records=json.loads(m.group(1))
    except Exception as exc: raise SystemExit("invalid editor SPELLS JSON: "+str(exc))
    return records, m.group(1)

def zip_dir(path, source):
    with ZipFile(path,"w",ZIP_DEFLATED,compresslevel=9) as z:
        for name in sorted(source):
            archive="forja-mineira-guia-magias/"+name[len(PLUGIN)+1:]
            info=ZipInfo(archive, date_time=(1980,1,1,0,0,0))
            info.compress_type=ZIP_DEFLATED
            info.external_attr=0o644<<16
            z.writestr(info,source[name],compress_type=ZIP_DEFLATED,compresslevel=9)
    with ZipFile(path) as z:
        verify(z.testzip() is None, path.name+" has corrupt entry")
        verify(len(z.namelist())==len(source),"zip file count mismatch")
        for name,bytes_ in source.items():
            arc="forja-mineira-guia-magias/"+name[len(PLUGIN)+1:]
            verify(z.read(arc)==bytes_,"zip content mismatch "+name)
    return hashlib.sha256(path.read_bytes()).hexdigest()

def main():
    p=argparse.ArgumentParser()
    p.add_argument("--base",default=BASE_EXPECTED)
    p.add_argument("--candidate",default="HEAD")
    p.add_argument("--output",default="qa/spell-06f/output")
    args=p.parse_args()
    verify(args.base==BASE_EXPECTED, "base SHA must be explicitly re-homologated")
    base=cmd("rev-parse",args.base).decode().strip()
    candidate=cmd("rev-parse",args.candidate).decode().strip()
    verify(base==BASE_EXPECTED,"unexpected baseline SHA")
    main_sha=cmd("rev-parse","refs/remotes/origin/main").decode().strip()
    verify(main_sha==BASE_EXPECTED,"main advanced; re-audit base before preparing release")
    verify(candidate!=base,"candidate equals baseline")
    paths=files_at(base)
    verify(paths==files_at(candidate),"unexpected plugin files added or removed")
    base_data={x:get(base,x) for x in paths}
    candidate_data={x:get(candidate,x) for x in paths}
    changed={x for x in paths if base_data[x]!=candidate_data[x]}
    verify(changed==EXPECTED_CHANGED,"unreviewed plugin file changes: "+repr(changed ^ EXPECTED_CHANGED))
    for k,sha in ORIGINAL_BLOBS.items(): verify(blob_sha(base_data[k])==sha,"baseline blob mismatch "+k)
    for k,sha in CANDIDATE_BLOBS.items(): verify(blob_sha(candidate_data[k])==sha,"candidate blob mismatch "+k)
    js=f"{PLUGIN}/assets/js/guide-spells.js"
    old_spells,old_literal=extracted_spells(base_data[js])
    spells,literal=extracted_spells(candidate_data[js])
    verify(old_literal==literal,"editorial card literal modified")
    verify(len(spells)==94 and len({r["id"] for r in spells})==94,"94 unique cards invariant")
    verify(sum(r["tagFonte"]=="Core 2024" for r in spells)==91,"Core 91 invariant")
    verify(sum(r["tagFonte"]=="HoF" for r in spells)==3,"HoF 3 invariant")
    css=f"{PLUGIN}/assets/css/guide-spells.css"
    verify(candidate_data[css].startswith(base_data[css]),"CSS contains changes outside isolated appendix")
    verify(b"grid-template-columns:minmax(0,1fr) max-content" in candidate_data[css],"mobile grid missing")
    entry=f"{PLUGIN}/forja-mineira-guia-magias.php"
    for version,data in [("1.0.9",base_data[entry]),("1.0.10",candidate_data[entry])]:
        verify(("Version: "+version).encode() in data,version+" header missing")
        verify(("FMMG_VERSION', '"+version+"'").encode() in data,version+" PHP constant missing")
        verify(b"add_shortcode( 'forja_guia_magias_bruxo_2024'" in data,"shortcode missing")
        verify(b"melhores-itens-para-bruxo-dnd-5e/" in data,"canonical internal link missing")
        verify(b"voldemort-dnd-5e-build-bruxo/" in data,"build canonical missing")
    out=ROOT/args.output
    out.mkdir(parents=True,exist_ok=True)
    backup=out/"guia-magias-1.0.9-github-baseline-ROLLBACK.zip"
    package=out/"guia-magias-1.0.10-RELEASE-CANDIDATE.zip"
    hashes={
      backup.name:zip_dir(backup,base_data),
      package.name:zip_dir(package,candidate_data),
    }
    manifest={
      "block":"SPELL-06F","status":"PREPARED_NOT_PUBLISHED","publication_allowed":False,
      "github_baseline_sha":base,"candidate_sha":candidate,
      "baseline_is_verified_installed_wordpress_backup":False,
      "plugin_folder":"forja-mineira-guia-magias",
      "baseline_version":"1.0.9","candidate_version":"1.0.10",
      "canonical_editorial_cards":{"total":94,"core":91,"hof":3,"editorial_sha256":hashlib.sha256(literal).hexdigest()},
      "changed_files":sorted(changed),"source_file_count":len(paths),
      "zip_sha256":hashes
    }
    (out/"manifest.json").write_text(json.dumps(manifest,indent=2,sort_keys=True,ensure_ascii=False)+"\n")
    (out/"SHA256SUMS.txt").write_text("".join(f"{digest}  {name}\n" for name,digest in sorted(hashes.items())))
    print("SPELL-06F PACKAGES_PREPARED "+json.dumps({"candidate":candidate,"baseline":base,"zip_sha256":hashes,"files":len(paths),"cards":94}))
if __name__=="__main__":main()
