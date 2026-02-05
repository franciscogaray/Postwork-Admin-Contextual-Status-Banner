# Woven & Wild: Admin Contextual Status Banner

A high-visibility WordPress plugin designed for the **Woven & Wild** content team to prevent the accidental sharing of unpublished "Draft" URLs with influencers or wholesalers. It displays a distinct, high-contrast warning banner when viewing non-public content.

## 🚀 Features

* **Status Detection**: Automatically identifies if the current view is a single post, page, or product with a status of draft, pending, or private.
* **Security & Permissions**: Visible only to logged-in users with `edit_posts` capabilities; never visible to the general public.
* **Safety UI**: A fixed-position, "safety orange" banner at the top of the viewport for immediate recognition.
* **Dynamic Labels**: Displays the specific status (e.g., "PREVIEWING DRAFT" or "PREVIEWING PENDING REVIEW").
* **Editor Shortcut**: Includes a "Return to Editor" link directing users to the specific post's edit screen.
* **UX Focused**: Positioned to avoid overlapping the default WordPress Admin Bar and fully responsive on mobile, tablet, and desktop.

## 🛠 Installation

1.  **Prepare the Plugin**: Create a folder named `woven-wild-status-banner` and place the `woven-wild-status-banner.php` file inside it.
2.  **Upload**: 
    * **Option A (Dashboard)**: Zip the folder and upload via **Plugins > Add New > Upload Plugin** in the WordPress dashboard.
    * **Option B (SFTP)**: Upload the unzipped folder directly to the `/wp-content/plugins/` directory.
3.  **Activate**: Navigate to the 'Plugins' menu in the WordPress dashboard and click **Activate** next to "Woven & Wild Admin Contextual Status Banner."

## 🔧 Technical Details

* **Hooks Used**: Utilizes `wp_body_open` for lightweight, optimized performance with no impact on site speed.
* **Compatibility**: Supports all custom post types, including Products, Posts, and Pages.
* **Standards**: Developed following WordPress Coding Standards (WPCS) for a clean, notice-free implementation.

## ✅ Acceptance Criteria

* The banner appears correctly on Products, Posts, and Pages.
* The banner disappears immediately once content is "Published".
* The "Return to Editor" link correctly redirects to the specific `post.php` URL.
