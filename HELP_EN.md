# 💎 iCert Reseller Module: Comprehensive Setup Guide
## The Smart Way to Automate SSL Provisioning in WHMCS

Welcome to seamless security. This documentation is not just an installation manual; it is your roadmap to delivering an exceptional User Experience (UX) for SSL sales. With this module, transform the technical complexities of SSL issuance into a "few simple clicks" for your customers.

---

### 🚀 Step 1: Installation & Deployment
To begin this journey, you first need to equip your WHMCS with the processing engines. The architecture is built upon two core components:

1.  **Manager Core**: The brain that handles authentication and communication with the central API.
2.  **Provisioning Server**: The delivery module that hands the final product to the customer.

#### 📦 Upload Instructions:
1.  Upload the **`icert_manager`** folder to:
    `root/modules/addons/`
2.  Upload the **`icertreseller`** folder to:
    `root/modules/servers/`

---

### ⚙️ Step 2: Core Configuration (iCert Manager)
This section establishes the bridge between your WHMCS and the certificate authority servers. Precision here ensures peace of mind later.

1.  Navigate to **System Settings > Addon Modules** in your WHMCS admin.
2.  **Activate** the **iCert Manager** module.
3.  Click **Configure** and enter the following credentials:
    *   **API Hostname**: The gateway URL (Default: `api.icert.ca`).
    *   **API Key**: Your golden access key (obtained from your reseller panel).
    *   **Auth Email**: The email address associated with your reseller account authentication.
    *   **Enable Logging**: System Black Box! (Recommended to keep enabled during initial setup for full transaction logs).

---

### 🛍️ Step 3: Product Creation
Now, let's stock your digital shelves.

1.  Go to **System Settings > Products/Services**.
2.  Create a new product type of **Other Product/Service**.
3.  Choose a catchy name (e.g., *Advanced DV SSL Certificate*).
4.  In the **Module Settings** tab:
    *   Select **`icertreseller`** as the module name.
    *   Wait for the page to refresh...
    *   Select your desired plan from the **SSL Product** dropdown (lists are fetched live from the API).
    *   **Save Changes**.

#### 💡 Pro Tip for Custom Fields:
Our system is intelligent.
*   **Domain**: It automatically utilizes the standard WHMCS domain field.
*   **Service ID**: The system automatically generates a hidden custom field to store the unique service ID. No manual database work required.

---

### 🖥️ Step 4: User Experience (Client Area)
We have discarded the traditional, dull interfaces for a modern, interactive panel. What will your customers see?

#### 1. Smart Configuration Wizard
No need to send users to external sites for CSR generation.
*   **Built-in CSR Generator**: Users can generate a private key and standard CSR with one click, securely within their browser (Client-Side).
*   **High Security**: Supports RSA 2048/4096-bit keys.

#### 2. Visual Status Dashboard
*   <span style="color:#ffc107">🟡</span> **Awaiting Configuration**: The user hasn't started the setup yet.
*   <span style="color:#17a2b8">🔵</span> **Pending Verification**: Setup is done; just waiting for email/DNS validation. (We actively remind users to check their Spam folders).
*   <span style="color:#28a745">🟢</span> **Active & Issued**: Done! Instant download available.

#### 3. One-Click Downloads
Users hate confusion. We've implemented clear buttons to download files with standard `.txt` extensions (for easy opening) or `.crt` where appropriate:
*   ✅ Download Certificate (CRT)
*   ✅ Download Private Key (Only during generation)
*   ✅ Download Full Bundle (ZIP) for easy installation on cPanel/DirectAdmin.

---

### 🔧 Troubleshooting & Support
Even the best systems sometimes need attention. Here is your prescription for common issues:

| Symptom | Diagnosis | Prescription |
| :--- | :--- | :--- |
| **API Connection Error** | Your server cannot reach `api.icert.ca`. | 1. Check server firewall settings.<br>2. Verify API Key in the Addon Module settings. |
| **Service ID Not Found** | Order exists in WHMCS but not in iCert. | Often occurs if your reseller credit was insufficient at the time of ordering. Top up your balance and manually trigger "Create" on the service. |
| **Invalid CSR** | User entered incomplete text. | Advise the user that the CSR must include the headers `-----BEGIN...` (Our wizard eliminates this error completely). |
| **Download 0kb Files** | Certificate not yet issued. | The service status must be **Approved** or **Active**. Click the "Refresh Status" button. |

---

### 🎨 Customization
This module is designed to be White-Label.
*   **Translations**: All text strings are located in `lang/english.php` (or `farsi.php`). Adapt the tone to your brand voice here.
*   **Styles**: The `templates/clientarea.tpl` file contains the CSS and HTML structure. You can align the color palette with your corporate identity.

---
*Proudly powered by the iCert Development Team*
*Security, Simpler than Ever.*
