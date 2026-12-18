# civiadvisory

## Usage

As a security-analyst/developer, you prepare a draft advisory:

```bash
# Create a new draft advisory
$ civiadvisory draft
Found info.xml for org.example.myextension.
Create .security/CIVI-CONTRIB-XXX-XXX.md.
$ vi .security/CIVI-CONTRIB-XXX-XXX.md
```

(*FIXME: Decide if we want an interactive questionnaire*)

```
# Check if advisories are well-formed (all advisories, or specific ones)
$ civiadvisory validate .security/CIVI-SA-XXX-XXX.md

$ git add .security
$ git commit -m 'Add draft advisory'
```

As a publisher, you finalize advisory with publication details:

```bash
# Confirm that all advisories are well-formed
$ civiadvisory validate

# Finalize the draft, filling in details about the actual versions+dates
$ civiadvisory publish --fix=1.10.2,1.11.0
Updated .security/CIVI-CONTRIB-XXX-XXX.md
```

As a tool-developer working on `civiadvisory`, you may wish to inspect its operations, eg

```bash
# Print the internal array/JSON representation of the Markdown document
$ civiadvisory inspect .security/CIVI-SA-XXX-XXX.md | json_pp
```

## Documentation / Specifications

* [cli.md](doc/cli.md): Describe CLI interface in more detail
* [file-format.md](doc/file-format.md): Describe file-format and fields
