# Gotenberg document converter (fileconverter_gotenbergpdf)

Converts Word, Excel, PowerPoint and OpenDocument files to PDF for Moodle with [Gotenberg](https://gotenberg.dev), a document conversion server you run yourself in Docker. Moodle needs a document converter so teachers can annotate submitted files in the assignment grader.

1. Run Gotenberg next to Moodle: `docker run -d --restart unless-stopped -p 3000:3000 gotenberg/gotenberg:8`
2. Site administration > Plugins > Document converters > Manage document converters: enable **Gotenberg**.
3. In its settings, set the Gotenberg URL, for example `http://gotenberg:3000` or `http://10.0.0.5:3000`.

- Converts doc, docx, odt, rtf, txt, xls, xlsx, ods, ppt, pptx and odp to PDF.
- No LibreOffice on the Moodle server, no cloud account, no files leave your network.
- Optional basic authentication, if you turn it on in Gotenberg.
- Moodle normally blocks requests to private addresses and ports other than 80 and 443. Because the Gotenberg address is set by an administrator, this converter skips that check, as Moodle's own Solr search and Python machine learning backend do. Keep Gotenberg on a private network.

Moodle 4.5 to 5.3. Built by DevLMS: https://devlms.com
