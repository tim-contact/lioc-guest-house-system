# PDF branding

New PDFs generated through the template renderer include the configured PNG logo before the document content. The local image is embedded directly, so PDF rendering does not need to fetch it over HTTP. The logo appears on the first page as part of the document flow, including template previews and newly generated invoice, registration, correspondence, journal and operations PDFs.

The logo path and alternative text are configured for `PdfBrandingService` in `config/services.yaml`. Set the path to an empty string to disable automatic branding. An unavailable or invalid PNG leaves the document unchanged. Templates that already contain a logo may display two logos; remove the duplicate from the editable template if needed. Existing saved binary PDF attachments are not changed retroactively.
