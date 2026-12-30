> # META
>
> This repo provides draft specs. If the specs are agreed, then follow-up projects include:
>
> 1. Generate code from the specs. Pass-through the specs/docs.
> 2. Update `civicrm-pingback` to use new format of `startVersion`/`fixVersion`.
> 3. Update `lab.c.o/security/` to call linter. Security MRs should include  well-formed advisory.

# civiadvisory

To publish a security advisory on `civicrm.org`, developers should provide a draft in Markdown. The Markdown file must follow some conventions. This
ensures that the data will flow smoothly to the main web-site, the in-app alerts, etc.

The tool `civiadvisory` helps you follow the conventions. It will ask a few basic questions, output a template, and validate (_lint_) the result.

When the advisory is published, some additional fields will be merged-in.

For example, consider the hypothetical advisories:

* `CIVI-SA-2027-999-999` ([draft](examples/CIVI-SA-2027-999-999-draft.md) or [published](examples/CIVI-SA-2027-999-999-publish.md))
* `CIVI-CONTRIB-2027-999-999` ([draft](examples/CIVI-CONTRIB-2027-999-999-draft.md) or [published](examples/CIVI-CONTRIB-2027-999-999-publish.md))

## Usage: Security Analyst/Developer

As a security-analyst/developer, you prepare a draft advisory:

```bash
# Create a new draft advisory
$ civiadvisory draft
Found info.xml for org.example.myextension.
Generated advisory ID: CIVI-CONTRIB-YYYY-XXX-XXX
...(optional prompts)...
Write draft .security/CIVI-CONTRIB-YYYY-XXX-XXX.md
```

If invoked interactively, the "(optional prompts)" will ask about a few fields (such as title and risk-assessment).

You may continue editing the `*.md` file to fill-in longer comments. Remember to commit the file.

```bash
$ git add .security
$ git commit -m 'Add draft advisory'
```

This is a draft, so you don't need to write everything all-at-once. However, before the advisory can be accepted,
it will need to pass validation. You can run the validator locally:

```bash
# Check if advisories are well-formed
$ civiadvisory validate
```

## Usage: Publisher

As a publisher, you finalize the advisory with publication details:

```bash
# Confirm that all advisories are well-formed
$ civiadvisory validate

# Finalize all drafts, filling in details about the actual versions+dates
$ civiadvisory publish --fix=1.10.2,1.11.0 -v
Found draft CIVI-CONTRIB-YYYY-XXX-XXX
Validate draft CIVI-CONTRIB-YYYY-XXX-XXX
Gather history for CIVI-CONTRIB-YYYY-XXX-XXX
Prepare final CIVI-CONTRIB-YYYY-XXX-XXX
Validate final CIVI-CONTRIB-YYYY-XXX-XXX
Write final CIVI-CONTRIB-YYYY-XXX-XXX

# Export to other formats
$ civiadvisory export --to=/tmp/export
```

## Usage: Tool Developer

As a tool-developer working on `civiadvisory`, you may wish to inspect its operations, eg

```bash
# Print the internal array/JSON representation of the Markdown document
$ civiadvisory inspect .security/CIVI-SA-YYYY-XXX-XXX.md
{
  "schema": "civi-contrib-draft",
  "id": "CIVI-CONTRIB-YYYY-XXX-XXX",
  "title": "SQLI in Widget",
  ...
}
```

## Documentation / Specifications

* [cli.md](docs/cli.md): Describe CLI interface in more detail
* [file-format.md](docs/file-format.md): Describe file-format and fields
* [code-style.md](docs/code-style.md): Guidelines for `civiadvisory` code
* [style-guide.md](docs/style-guide.md): Guidelines for writing text in advisories
