# AtmosRoute — laptop transfer

Current Android app, PHP admin, research data and AVP migration snapshot, prepared **6 December 2026**. This private repository is a transfer package for the project owner.

## Start here

1. Read **ATMOSROUTE-LAPTOP-HANDOFF.txt** for the project context and current limitations.
2. Open **Releases** and download **AtmosRoute-Laptop-Migration-2026-12-06.zip** from the laptop migration release.
3. Copy **ATMOSROUTE-MIGRATION-KEY.txt** separately from the PC to the laptop. The key is deliberately absent from GitHub.
4. Extract the full download, then give laptop Codex this folder and ask it to read **START-ON-LAPTOP.txt** and the handoff before continuing.

The smaller **AtmosRoute-Source-2026-12-06.zip** in the repository contains the current source only. The release download adds the research data, private migration envelope, current APK and video/editing media.

## Included in the full download

- Current Android project and PHP admin source, not the older November source ZIPs.
- A fresh MySQL logical export inside the authenticated encrypted private bundle.
- Existing Android/Firebase/server settings and signing material, encrypted for owner-to-owner transfer.
- NOAH geographic layers, spatial indexes and source references; weather historical/raw/model artifacts; traffic research material with provenance.
- Existing version **2.17.0 / code 23** debug APK.
- Latest **five-minute 1080p cinematic AVP**, subtitles and its working editing project/media.
- Handoff, restoration instructions, decryption helper and SHA256 checksums.

## What remains separate

Firebase data remains in the existing Firebase project. This repository does not create a new Firebase project or change its rules. Android Studio, XAMPP, Android SDKs and Python environments must be installed/configured on the laptop. Build caches, virtual environments, disposable job/process files, obsolete backups and prior video exports are excluded.

The unlock key is the only transfer item that must be moved through a separate private channel, such as a USB drive. Keep it outside the repository. The encrypted bundle uses AES-256-GCM; decryption was checked against the original archive before upload.

## Checks and scope

Source/data ZIP integrity and the encrypted private-bundle round trip were checked locally. The handoff identifies previous dated application checks and outstanding verification needs. These checks do not certify that the laptop is already configured or that all experimental ML features are trained/validated.

Keep this repository and release **private**. Dataset classifications, attribution and usage limitations remain in their original manifests. Mapped susceptibility, provider forecasts and confirmed incident reports are different kinds of evidence.
