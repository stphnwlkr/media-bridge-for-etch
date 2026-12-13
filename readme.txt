=== Uplink Media Bridge for Etch ===
Contributors: stphnwlkr
Tags: etch, media, folders, wicked folders, happyfiles
Requires at least: 7.0
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 2.11.1
License: GPL-3.0-or-later

Manage Etch Collections directly in WordPress, with optional Wicked Folders or HappyFiles synchronization.

== Description ==

Uplink Media Bridge for Etch lets you organize Etch Collections directly in the WordPress media library. Manage images, curate collection order, build galleries, and create reusable Etch image loops without opening the builder.

Etch must be installed and active. Wicked Folders and HappyFiles are optional integrations, not requirements.

= Choose your media workflow =

Use the WordPress Media Library with Etch Collection tools, or choose the Enhanced Media Manager with a customizable name, collection navigation, and grid, masonry, and list views. Settings are under Media > Uplink Media Bridge.

The Enhanced Manager includes search, filters, adjustable thumbnail sizes, bulk collection assignments, attachment editing, and light, dark, or automatic appearance. The collection sidebar has a remembered draggable width in the WordPress, Enhanced, and Etch Asset Manager views. Media Health helps identify issues such as missing alt text, missing image sizes, and oversized files. Optional EXIF information shows available camera metadata.

= AVIF uploads and missing image sizes =

When the host cannot resize AVIF images, the browser automatically generates missing sizes during uploads. This works in the WordPress library and Enhanced Manager, including registered custom crops. Original AVIF files and their embedded EXIF stay unchanged; browser-generated copies omit EXIF. Keep the upload page open until processing finishes. Failed size generation can be retried without uploading the image again. Existing images can be repaired under Health > Missing image sizes. Local repair supports still AVIF originals up to 40 megapixels and 32 MB.

= Collections and custom image order =

Create, rename, move, and delete collections. Assign an image to multiple collections and drag selected images into a collection. An experimental depth setting extends collection management to as many as five levels.

Open a collection and choose Reorder to arrange images by dragging individual images or a selected group. Each collection keeps its own order, so a shared image can appear in different positions in different collections. Changes save automatically. Keyboard users can move a focused image with Alt plus an arrow key.

= Etch image loop generator =

Choose a collection by name, select an image order and limit, and preview the generated query. Copy the query for manual use, or give the loop a name and add it to the Etch loop library. The generator is available in settings and the Enhanced Manager.

Generated loops read current collection membership and order as images are added, removed, or reordered. Existing loops are preserved. Saving to the Etch loop library requires administrator settings access.

= Upload previews, renaming, and replacement =

Preview selected images and edit filenames before uploading, including after supported pre-upload optimization. A selectable queue lets you review one image at a time. File extensions follow the resulting format. Keep originals bypasses supported pre-upload optimization.

File replacement is optional and disabled by default. Enable it in Settings > File replacement, or leave it off if another plugin handles replacement. Select one file and choose between:

* Keep the existing filename and URL. The replacement must have the same file type and extension after optimization. Existing thumbnail URLs are refreshed. Browser or CDN caches may need clearing.
* Use the replacement filename and type. This creates a new file URL and permits a different format. Old files are retained for links written directly into content; those links are not rewritten.

Both options preserve the attachment ID, title, alt text, caption, description, collections, and custom collection order. The dialog shows the retained filename when applicable and displays replacement errors directly in the dialog.

= Collection galleries =

Choose Collection Slider to show one or several images at a time, with responsive image counts, configurable navigation, autoplay, Play/Pause, and a visible countdown. Optional lightbox photo details display only selected, available EXIF fields.

Display collection images with the Collection Gallery block or the `[etch_collection_gallery]` shortcode. Choose a layout, image size, captions, custom collection order, and lightbox settings. A shortcode generator provides a preview and copyable code.

Example: `[etch_collection_gallery collection="portfolio" layout="grid" columns="3" limit="24"]`

= Optional integrations =

Wicked Folders and HappyFiles can synchronize folder hierarchies and media assignments with Etch Collections. Settings label this feature 3rd party folder sync. Review migration and cleanup guidance before removing an existing folder provider.

Media Bridge also adds an optional uniform square-grid view with adjustable thumbnail widths to the Etch Asset Manager. This does not add collection-specific sorting to that manager.

Supported Cimo pre-upload optimization runs through the shared upload workflow. The Enhanced Manager also offers browser-based compression and format conversion without Cimo Pro. Instant Images and Ops Center integrations are available when those plugins are installed.

= Permissions and data =

Media Bridge respects WordPress attachment permissions and Etch taxonomy capabilities. Collection management and media editing remain limited to users with the required access.

Deactivation and uninstall cleanup options are available in About. Review them before enabling cleanup, especially when using a third-party folder provider. Back up the site before migration or cleanup. Deactivating Media Bridge stops its gallery blocks and shortcodes from rendering; saved content remains available when the plugin is reactivated.

= Documentation =

[Read the complete documentation](https://github.com/stphnwlkr/media-bridge-for-etch/blob/main/README.md) for migration, permissions, EXIF, shortcode attributes, integrations, and data retention details.

= Image focal points =
Enable visual focal point pickers in the plugin settings. This option is off by default. In the Enhanced Media Manager, open an image and choose Focal point. Drag the marker, review the crop, and select Save focal point. Existing Media Focus Point attachment positions are available automatically.

To override the default for one post, open Featured image focal point in the WordPress post sidebar, set the position, and save the post. Choose Use image default to clear the override.

On the Etch frontend, use a Dynamic Image with a WordPress media ID, or bind its media ID to the post’s image ID to use the featured-image override. The editing canvas can show a different crop when it is using only the saved attachment position. To style a specific image in Etch, select it, click Focal Point next to Add Attributes, choose a CSS class, and click Add to CSS. Save in Etch to persist the class change. Use Cover and constrain the dimensions of the image itself to see the crop.

== Installation ==

1. Install and activate Etch.
2. Install and activate Uplink Media Bridge for Etch.
3. Open Media > Uplink Media Bridge to choose the media workflow and optional integrations.
4. Open the media manager to organize collections and images.

== Screenshots ==

1. Collection Gallery block displaying a three-column grid, with collection, layout, image size, crop, and aspect-ratio controls in the block sidebar.
2. Collection Gallery block excluding child collections while displaying a cropped three-column image grid.
3. Gallery source controls for choosing an Etch collection, including child collections, and setting the maximum image count.
4. Collection Gallery block with grid layout controls and custom lightbox options open in the block sidebar.
5. Empty Collection Gallery block prompting the editor to choose an Etch collection.
6. Gallery and shortcode documentation covering the block, shortcode attributes, and custom lightbox options.
7. Media Bridge settings with the Enhanced Manager selected as the default media workflow.
8. Etch EXIF settings and documentation with dynamic-data examples, available fields, and GPS privacy guidance.
9. Media Bridge settings with the WordPress Media Library and native Etch Collection tools selected.
10. Media upload screen with collection assignment, drag-and-drop area, Cimo optimization bypass, and new-collection access.
11. Instant Images tab in the featured-image selector with Unsplash and other image providers.
12. Etch Collections featured-image selector with collection navigation, search, filters, layout controls, and a selected image.
13. Collection gallery shortcode generator with a live preview and controls for layout, thumbnails, child collections, and image order.
14. New collection dialog with collection name and parent collection fields.
15. Collection management dialog for adding multiple collections or deleting selected collection assignments without deleting media.
16. Full-screen attachment editor showing Cimo compression results in the Optimization tab.
17. Full-screen attachment editor showing camera settings and location metadata in the EXIF tab.
18. Full-screen attachment editor with title, alt text, caption, description, and hierarchical collection assignment controls.
19. Media Health navigation showing issue counts for missing alt text, missing image sizes, oversized files, and other checks.
20. Media Health workspace with scan progress, issue categories, search, filters, layout controls, and affected media cards.
21. Appearance editor with separate dark-palette controls and contrast ratios for interface text, surfaces, badges, and controls.
22. Display panel for thumbnail size and optional card details including filename, author, date, MIME type, file size, dimensions, and EXIF status.
23. Etch Collections media manager in masonry view with nested collections, search, filters, media details, status icons, and selection controls.
24. Etch Collections media manager in grid view with nested collections, search, filters, collection badges, and selection controls.
25. Etch Collections media manager in list view with thumbnails, file details, collection badges, status icons, and selection controls.

== Upgrade Notice ==

= 2.8.2 =
Fixes a Gutenberg editor error when clicking a Ramka Gallery thumbnail.

= 2.8.1 =
Improves attachment saving and adds crop options and EXIF photo details to Ramka Gallery.

= 2.8.0 =
Adds Ramka Gallery as a separate block and adds opening-view and photo-limit settings to Collection Gallery.

= 2.7.7 =
Restores automatic font grid previews removed in 2.7.6. Reload the Etch builder after updating.

= 2.7.6 =
Improves Etch Asset Manager index freshness, font matching, and refresh performance. Supports Etch 1.8's media API and older Etch versions. Unidentified font tiles show their preview after selection.

= 2.7.2 =
Adds automatic browser AVIF size generation on hosts without AVIF editing support, plus missing-size repair and safe retries.

= 2.7.0 =
Adds image-size optimization choices, compression exclusions, a unified Enhanced Manager UI, and drag-to-move collection assignments.

= 2.5.7 =
Preserves safe HTML, including attribution links, when captions are saved in Media Bridge.

= 2.5.6 =
Adds live previews for uploaded WOFF, WOFF2, TTF, and OTF fonts throughout the WordPress and Etch media interfaces.

= 2.5.5 =
Adds resizable collection panels, global tree controls, and support for Cimo 1.5 upload hooks.

= 2.5.4 =
Adds clickable pills and dots, responsive indicator layouts, and independent slide-count positioning in opposite layouts.

= 2.5.3 =
Adds an option to hide the in-page slider Play/Pause button. Existing sliders retain their current controls.

= 2.5.2 =
Adds progress styles and visibility, split status/control layouts, and configurable button text and icon sizes.

= 2.5.1 =
Adds fullscreen lightbox slideshows with independent playback settings, an optional launch button, and fading controls.

= 2.5.0 =

Adds configurable collection sliders, autoplay controls, and selectable lightbox EXIF details. Existing galleries retain their layouts.

= 2.4.0 =

Adds upload previews and renaming, opt-in file replacement with optimization support, and clearer Settings and About pages. File replacement remains disabled until enabled in Settings.

= 2.2.14 =

Adds a collection-name image loop generator that saves reusable queries into the Etch loop library.

= 2.2.13 =

Adds collection-specific image reordering, Etch loop custom sorting, and a Custom order option for Collection Gallery blocks.

= 2.2.12 =

Adds 16:9, 4:3, and 1:1 aspect-ratio choices to uniform grids in the Enhanced Manager and Etch Asset Manager.

= 2.2.11 =

Fixes top-level collection creation in the single and bulk collection tools.

= 2.2.10 =

Adds an optional uniform-grid view with thumbnail resizing to the Etch builder Asset Manager. It is enabled by default.

= 2.2.9 =

Fixes Site Icon and Site Logo selection in the WordPress Appearance editor when the Enhanced Manager is active.

= 2.2.8 =

Adds an Experimental option to manage up to five Etch Collection levels through Media Bridge while Etch's Asset Manager remains limited to two-level editing.

= 2.2.7 =

Makes newly created or changed collections immediately available as upload destinations without reloading the page.

= 2.2.6 =

Saves attachment metadata edits made in the Enhanced Manager inserter before inserting or leaving the attachment.

= 2.2.5 =

Adds suspected duplicate detection and visible filenames to Media Health.

= 2.2.4 =

Keeps the Enhanced Manager upload screen visible throughout uploads and adds progress feedback.

= 2.2.3 =

Fixes ACF and Meta Box taxonomy image selection and replacement in both WordPress and Enhanced Manager workflows.

= 2.2.2 =

Prevents unsupported image formats from producing EXIF reader warnings.

= 2.2.1 =

Displays attachment titles and fallback filenames without exposing HTML or URL encoding.

= 2.2.0 =

Adds Etch Collections throughout the native WordPress media library, improves attachment editing, and offers a clear choice between WordPress and the Enhanced Media Manager.

= 2.1.2 =

Adds matching list, grid, and masonry views to the media inserter and corrects featured-image selection after removal.

= 2.1.1 =

Restores the current featured-image selection without forcing Details open, speeds up first-time selection, and fixes collapsed collection alignment.

= 2.1 =

Adds a unified media workflow with optimization reporting, a purpose-built uploader, consistent attachment editing, and improved collection management.

= 2.0.7 =

Adds clearer palette controls and live WCAG contrast indicators for text and icons.

= 2.0.6 =

Improves attachment selection and editing with a clearer tabbed inspector and stable modal controls.

= 2.0.5 =

Keeps the media selector stable while switching tabs and separates primary title text from selected-state accent text.

= 2.0.4 =

Moves the complete interface palette into the media manager with live previews, portable appearance files, and compact previews for non-image files.

= 2.0.3 =

Restores the Media Bridge icon in the settings header.

= 2.0.2 =

Prevents an attachment metadata cleanup error on newer WordPress versions. Updating is recommended for all 2.0 users.

= 2.0.1 =

Adds native library deep links for attachments and uploads, plus a readiness event for integrations. Clear All no longer resets search.

= 2.0.0 =

Adds the redesigned media workspace, full attachment editing, Media Health, Etch image EXIF data, and a command hook for Uplink Ops Center.

= 1.5.3 =

Adds multisite cleanup overrides and collection reordering, including reliable Option/Alt+Arrow keyboard movement.

= 1.5.2 =

Adds opt-in cleanup on deactivation or deletion, parent collection count display options, and removal-impact guidance.

= 1.5.1 =

Adds a responsive, pinnable media-library drawer and clearer attachment information. Etch must remain installed and active.

== Configurable Collection Slider ==

Insert Collection Slider and select a collection. Choose one image for a single-image slider or up to eight for a carousel. Tablet and mobile counts can reduce the desktop count. Navigation button settings control position, alignment, shape, and text or icons. Playback settings add optional autoplay, a two-to-twenty-second interval, and a visitor Play/Pause button. Autoplay pauses on hover or when offscreen, stops for manual navigation and keyboard focus, and respects reduced motion. Shortcodes also accept autoplay="true" interval="5000". Existing single-image sliders retain their one-image behavior. The Etch gallery dialog provides the same settings; its preview remains static.

Example: [etch_collection_gallery collection="123" layout="slider" slides="4" carousel_tablet="2" carousel_mobile="1" nav_position="bottom" nav_alignment="end" nav_shape="pill" nav_content="icon"]

== Changelog ==

= 2.11.1 =
* Fix attachment caption lookups that could trigger the WordPress content filter during an Etch image-cache rebuild and interfere with LearnDash course output.

= 2.11.0 =
* Add a Focal Point control to the selected Image or Dynamic Image in the Etch builder.
* Preview the crop, choose or create a CSS class, and write object-position with Add to CSS. Save in Etch to keep the change.
* Open the draggable picker beside the image’s media control.
* Choose 1:1, 4:3, 3:2, 16:9, or 4:5 in all crop previews. The default is 16:9 and the choice only affects the preview.

= 2.10.0 =
* Add optional visual image focal points with a draggable marker, rule-of-thirds guides, and a live crop preview.
* Set a default in the Enhanced Media Manager and an optional featured-image override in the WordPress post sidebar.
* Apply positions as frontend CSS defaults in Etch and WordPress so element styles can override them without `!important`.
* Reuse existing attachment positions saved by Media Focus Point.
* Read the same featured-image coordinates as MRW. Automatic application for Etch Dynamic Images is available on the frontend.

[Full changelog on GitHub](https://github.com/stphnwlkr/media-bridge-for-etch/blob/main/CHANGELOG.md).

= 2.9.2 =
* Retested upload, insert, and featured-image optimization on WordPress 7.2.
* Skip oversized JPEGs before Cimo decoding and explain Uplink’s megapixel cutoff.
* Optimize eligible WordPress image sizes during insertion while preserving originals above the 40-megapixel limit.
* Keep the standalone Media Library and omit the experimental block-editor Media Manager.

= 2.9.1 =
* Keep the upload window open until queued files finish processing. Uploaded images become selectable after the batch completes.
* Optimize existing images from the enhanced media picker before inserting them or setting a featured image.

= 2.9.0 =
* Tested with WordPress 7.2.
* Add an optional WebP optimizer for JPEG and PNG files in the enhanced upload queue when Cimo is unavailable. Preview the smaller file or switch back to the original before uploading.

= 2.8.2 =
* Fixes an issue where clicking a Ramka Gallery thumbnail in Gutenberg could open the image inside the editing frame and trigger an editor error. Thumbnails now select the gallery block in the editor.

= 2.8.1 =
* Saves changes to title, alt text, caption, and description when you leave a field, including when you click into another field or press Tab. Save also commits changes. Typing no longer triggers save requests.
* Shows the save confirmation below the inspector controls so it stays clear of the buttons.
* Defaults Ramka Gallery to a cropped mosaic and adds tile aspect-ratio options for original proportions, square, 4:3, 16:9, and 4:5. The lightbox shows the full photo.
* Adds an aperture button to view available EXIF photo details in the Ramka lightbox.
* Fixes oversized lazy-loaded thumbnails that could make the gallery jump when changing photos.

= 2.8.0 =
* Adds the separate Ramka Gallery block with the demo’s masonry photo wall, Peek and Theater views, scroll-snap navigation, zoom, and pull-to-dismiss.
* Adds a per-gallery opening view and visible photo limit with a +N tile in the Ramka Gallery and the existing custom Collection Gallery.

= 2.7.7 =
* Restores font previews before selection in the Etch Asset Manager grid, including collection and search views.
* Validates the complete visible grid against a fresh media snapshot before matching font placeholders. Native IDs and source URLs remain preferred.
* Keeps Etch 1.8 API support, the authenticated fallback for older Etch versions, stale-index protection, and batched refreshes. Compression and restoration are unchanged.

= 2.7.6 =
* Uses Etch 1.8's media read API when available, with the existing authenticated WordPress fallback for older Etch versions.
* Refreshes the builder media index after successful media and collection changes, rejects stale in-flight results, and allows failed reads to recover.
* Matches font previews by verified attachment identity instead of tile position. Unidentified font tiles keep Etch's placeholder until selection identifies the attachment.
* Coalesces Asset Manager refreshes and ignores unrelated builder changes. Releases observers when the manager closes.
* Fixes Escape closing native attachment details before the thumbnail-size popover. Media Bridge compression and restoration are unchanged.

= 2.7.5 =
* Uses the original Dark appearance spacing as the shared layout for Light, Dark and Auto, with 18px manager padding.

= 2.7.4 =
* Keeps manager spacing and height consistent in Light, Dark and Auto appearance modes, including mobile layouts.

= 2.7.3 =
* Fixes uploads being assigned to collections selected in previously closed media windows.
* Captures each upload destination when the file enters the queue, including Uncategorized.
* Shows the installed version beside the WordPress collection manager title.

= 2.7.2 =
* Automatically generates missing AVIF sizes in the browser when the host cannot resize AVIF uploads, including registered custom crops.
* Adds manual repair of missing sizes in Media Health for existing images.
* Preserves original AVIF files and embedded EXIF, and registers generated sizes for WordPress responsive images.
* Shares a processing queue across upload callbacks, waits before completing enhanced uploads, and skips sizes already generated by WordPress's browser pipeline.
* Shows progress and offers retry on the same attachment if size generation fails.
* Validates upload permissions, attachment ownership, original-file fingerprints, dimensions and file types. Automatic processing follows WordPress upload/edit permissions; manual repair retains compression role restrictions.

== Image compression and photo maps ==

Under Media > Uplink Media Bridge > Compression, use the master switch and choose WebP, AVIF, JPEG XL or JPG to let permitted users compare the enabled formats in the Enhanced editor's Optimization tab. Quality controls and full-size previews help compare results before saving. All sizes converts recorded WordPress and custom sizes except those excluded on the Compression tab. No sizes are excluded until an administrator selects them. For example, exclude thumbnail (150 × 150) to keep thumbnail files unchanged. Choose Selected sizes and check an excluded size to override it for one conversion. Size names sharing one physical file are excluded and overridden together. Choose Main image only or Selected sizes to limit processing. Unselected files remain unchanged, with original files retained for restoration. JPEG XL adds responsive picture sources with the original image as fallback. Existing picture elements, CSS backgrounds and external links keep the original format. Current-site content, metadata and options referencing converted WebP, AVIF or JPG files are updated. Custom tables and external sites are outside this workflow. Module workers, WebAssembly and OffscreenCanvas are required. Animated source images are left unchanged. Compression settings also provide separate role selections for compression and restoration. Both default to administrators only. Selected users must still be able to upload files and edit the specific image. Restoration access is independent of the compression master switch.

GPS exposure and photo maps are off by default and require separate opt-ins under EXIF. The EXIF display option in the Enhanced Manager must also be on. Maps use bundled Leaflet 1.9.4. Opening a photo's EXIF map requests tiles from Esri World Imagery or OpenStreetMap and sends the displayed location, IP address and browser information to that provider. No map tiles are requested when mapping or GPS exposure is disabled.

Esri terms: https://www.esri.com/en-us/legal/terms/full-master-agreement
Esri privacy: https://www.esri.com/en-us/privacy/privacy-statements/privacy-statement
OpenStreetMap terms: https://osmfoundation.org/wiki/Terms_of_Use
OpenStreetMap privacy: https://osmfoundation.org/wiki/Privacy_Policy

Bundled image encoders run locally. Codec source, build and license references are in assets/vendor/jsquash/SOURCES.md. Leaflet source and license are in assets/vendor/leaflet. This release uses GPL-3.0-or-later for compatibility with the bundled Apache-2.0 codec wrappers. Third-party libraries retain their own licenses.

== Source code and builds ==

The ZIP includes editable PHP, JavaScript and CSS for all first-party code. assets/gallery-lightbox.js is the original handwritten source, not a generated or minified bundle. Edit it directly; no npm, webpack, transpiler or compilation step is required. The separate Ramka Gallery uses a compiled viewer. Its editable entry, pinned upstream source, build steps and licenses are listed in assets/ramka-gallery/SOURCES.md.

Development repository: https://github.com/stphnwlkr/media-bridge-for-etch

To make an installable ZIP, place media-bridge-for-etch.php, uninstall.php, readme.txt, LICENSE and the includes, assets and blocks directories inside a media-bridge-for-etch folder and ZIP that folder. Development tests, reports and old builds are excluded from the runtime package. The development checkout also provides python3 tools/build.py for this packaging step.

Bundled third-party assets retain their upstream source, build and license references in the sections below and their assets/vendor SOURCES.md files. Browser Image Compression includes readable original sources in its source map. Leaflet includes leaflet-src.js.

== Third-party licenses ==

Lucide outline icons are bundled under ISC and MIT licenses. Source and full license notices are included in assets/vendor/lucide/. Web Awesome and Leaflet license notices remain in their respective assets/vendor/ directories.
