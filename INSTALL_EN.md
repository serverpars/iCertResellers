# iCert SSL Reseller Module for WHMCS
## Installation & Configuration Guide

Welcome to the **iCert SSL Reseller Module**. This professional integration allows you to automate SSL certificate provisioning, revocation, and management directly within WHMCS.

This module is designed with a **White-Label** client experience in mind. Your clients will interact with a seamless "SSL Service" interface without direct references to the backend provider.

---

### 📋 Prerequisites

*   WHMCS v8.0 or later
*   PHP 7.4 or later
*   iCert Reseller Account (API Key & Auth Email)
*   IonCube Loader (Standard for WHMCS)

---

### 📂 Directory Structure

The module consists of two main components that must be uploaded to your WHMCS installation:

1.  **Addon Module (Manager)**:
    *   Source: `icert_manager`
    *   Destination: `/modules/addons/icert_manager/`
2.  **Server Module (Provisioning)**:
    *   Source: `icertreseller`
    *   Destination: `/modules/servers/icertreseller/`

---

### 🚀 Step 1: Installation

1.  **Upload Files**: Upload the folders mentioned above to their respective directories in your WHMCS root.
2.  **Verify Permissions**: Ensure the file permissions are correct (typically `755` for folders and `644` for files).

---

### ⚙️ Step 2: Configuration (Global)

Before creating products, you must configure the API connection.

1.  Log in to your **WHMCS Admin Area**.
2.  Navigate to **System Settings > Addon Modules**.
3.  Locate **iCert Reseller Manager** and click **Activate**.
4.  Click **Configure** and enter your credentials:
    *   **API Hostname**: `api.icert.ca` (or as provided by your supplier).
    *   **API Key**: Your full Bearer Token from the reseller panel.
    *   **Authentication Email**: The email address used for your reseller account.
    *   **Enable API Logging**: Recommended for initial setup and debugging.
5.  **Access Control**: Check the box for **"Full Administrator"** (or other admin role groups) to grant access.
6.  Click **Save Changes**.

---

### 📦 Step 3: Importing Products (Recommended)

The easiest way to set up your products is using the built-in Import Tool.

1.  Navigate to **Addons > iCert Reseller Manager**.
2.  Click on the **Import Products** tab.
3.  **Set Margin**: Enter your desired profit margin (e.g., `20` for 20%).
4.  **Select Products**: Check the boxes for the SSL certificates you wish to sell.
5.  Click **Import Selected**.
    *   *This will automatically create the Product Group (SSL Certificates) and the Products with correct pricing and configuration.*

---

### 🛠️ Step 4: Manual Product Configuration (Advanced)

If you prefer to link an existing product or create one manually:

1.  Go to **System Settings > Products/Services**.
2.  Create a new product (Type: **Other Product/Service**).
3.  In the **Module Settings** tab:
    *   **Module Name**: Select `icertreseller`.
    *   **SSL Product**: Select the matching iCert product from the dropdown.
    *   **Custom Fields**:
        *   **Domain**: The module automatically uses the standard Domain field or creates a custom field named `Domain` if "Require Domain" is unchecked in product details.
        *   **Service ID**: A hidden custom field automatically created to store the order reference.
4.  **Welcome Email**: Select "Hosting Account Welcome Email" or a custom SSL email.
5.  Save Changes.

---

### 💻 Header & Template Customization

The client area template is fully responsive and supports **Farsi** and **English** out of the box.

*   **Template File**: `/modules/servers/icertreseller/templates/clientarea.tpl`
*   **White-Labeling**: The interface uses "SSL Service" as the provider name by default. You can customize the CSS/HTML in the template file to match your branding.

---

### 🛡️ Features Overview

*   **Auto-Provisioning**: Immediate order placement upon payment.
*   **Smart CSR Generator**: Clients can generate secure Private Keys and CSRs directly in the browser (client-side generation for security).
*   **Verification Options**: Supports Email, DNS, and File verification.
*   **Management Actions**:
    *   **Reissue**: Free unlimited reissues.
    *   **Revoke**: Certificate revocation.
    *   **Status Sync**: Real-time status updates (Issued, Pending, active, etc.).
*   **Download Center**: One-click download for Certificate (CRT), CA Bundle, and Private Key.

---

### ❓ Troubleshooting

**Q: "API Connection Error" in Module Settings?**
> A: Double-check your API Key and Auth Email in the *Addon Module* settings. Ensure your server firewall allows outgoing connections to the API Hostname.

**Q: Products are not listing in the Import tool?**
> A: Verify that the Addon Module is activated and credentials are correct. Check `Utilities > Logs > Module Log` for detailed error responses.

**Q: "Service ID not found" error for client?**
> A: This happens if the order failed at the checkout stage (e.g., insufficient funds in reseller account). Check the Module Log to find the exact cause, then manually accept the order or use the "Create" button in the admin service page.

---
**Version**: 1.0.0
**Support**: Contact your module provider.
