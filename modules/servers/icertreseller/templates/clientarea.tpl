{literal}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    :root {
        --icert-primary: #0056b3;
        --icert-secondary: #6c757d;
        --icert-success: #28a745;
        --icert-danger: #dc3545;
        --icert-warning: #ffc107;
        --icert-info: #17a2b8;
        --icert-light: #f8f9fa;
        --icert-dark: #343a40;
        --icert-border: #dee2e6;
        --icert-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        --icert-radius: 8px;
    }

    .icert-module {
        font-family: inherit;
        color: #333;
        line-height: 1.6;
    }

    /* Card Design */
    .icert-card {
        background: #fff;
        border: 1px solid var(--icert-border);
        border-radius: var(--icert-radius);
        box-shadow: var(--icert-shadow);
        margin-bottom: 25px;
        overflow: hidden;
        transition: box-shadow 0.3s ease;
    }
    .icert-card:hover {
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }
    .icert-card-header {
        background: var(--icert-light);
        padding: 15px 20px;
        border-bottom: 1px solid var(--icert-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .icert-card-header h3 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--icert-dark);
    }
    .icert-card-body {
        padding: 25px;
    }

    /* Stepper */
    .icert-stepper {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        counter-reset: step;
        position: relative;
    }
    .icert-stepper::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 2px;
        background: var(--icert-border);
        z-index: 0;
    }
    .icert-stepper-item {
        position: relative;
        z-index: 1;
        background: none;
        text-align: center;
        flex: 1;
    }
    .icert-stepper-icon {
        width: 40px;
        height: 40px;
        background: #fff;
        border: 2px solid var(--icert-border);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--icert-secondary);
        font-weight: bold;
        transition: all 0.3s;
        margin-bottom: 8px;
    }
    .icert-stepper-label {
        font-size: 0.9rem;
        color: var(--icert-secondary);
        font-weight: 500;
        display: block;
    }
    .icert-stepper-item.active .icert-stepper-icon {
        border-color: var(--icert-primary);
        background: var(--icert-primary);
        color: #fff;
    }
    .icert-stepper-item.active .icert-stepper-label {
        color: var(--icert-primary);
        font-weight: bold;
    }

    /* Tabs */
    .icert-nav-tabs {
        display: flex;
        flex-wrap: wrap;
        border-bottom: 2px solid var(--icert-border);
        margin-bottom: 20px;
        padding: 0;
        list-style: none;
    }
    .icert-nav-item {
        margin-bottom: -2px;
        margin-right: 20px;
    }
    .icert-nav-link {
        display: block;
        padding: 10px 15px;
        color: var(--icert-secondary);
        text-decoration: none;
        border-bottom: 2px solid transparent;
        font-weight: 500;
        transition: all 0.2s;
        cursor: pointer;
    }
    .icert-nav-link:hover, .icert-nav-link.active {
        color: var(--icert-primary);
        border-bottom-color: var(--icert-primary);
        background: transparent;
    }
    /* Fix for RTL tabs */
    body.rtl .icert-nav-item { margin-right: 0; margin-left: 20px; }

    /* Forms & Inputs */
    .icert-form-control {
        border-radius: 6px;
        border: 1px solid var(--icert-border);
        padding: 6px 12px;
        height: auto;
        min-height: 38px;
        width: 100%;
        transition: border-color 0.2s;
    }
    .icert-form-control:focus {
        border-color: var(--icert-primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1);
    }
    textarea.code-area {
        font-family: 'Consolas', 'Monaco', monospace;
        font-size: 0.85rem;
        background: #fdfdfd;
        color: #d63384;
        direction: ltr !important;
        text-align: left !important;
    }

    /* Choice Boxes */
    .icert-choice-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }
    .icert-choice-box {
        border: 2px dashed var(--icert-border);
        border-radius: var(--icert-radius);
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    .icert-choice-box:hover {
        border-color: var(--icert-primary);
        background: rgba(0, 86, 179, 0.03);
        transform: translateY(-2px);
    }
    .icert-choice-icon {
        font-size: 40px;
        color: var(--icert-primary);
        margin-bottom: 15px;
    }
    .icert-choice-title {
        font-weight: bold;
        margin-bottom: 10px;
        font-size: 1.1rem;
    }
    .icert-choice-desc {
        color: var(--icert-secondary);
        font-size: 0.9rem;
    }

    /* Buttons */
    .btn-icert {
        border-radius: 6px;
        padding: 8px 16px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: opacity 0.2s;
    }
    .btn-icert-primary { background: var(--icert-primary); color: #fff; }
    .btn-icert-success { background: var(--icert-success); color: #fff; }
    .btn-icert-danger { background: var(--icert-danger); color: #fff; }
    
    .btn-icert-primary:hover, 
    .btn-icert-success:hover, 
    .btn-icert-danger:hover { 
        color: #fff !important; 
        filter: brightness(0.9); 
        opacity: 1; 
    }

    .btn-icert-outline { background: transparent; border: 1px solid var(--icert-border); color: var(--icert-secondary); }
    .btn-icert-outline:hover { background: var(--icert-light); color: var(--icert-dark); border-color: var(--icert-secondary); opacity: 1; }
    
    .btn-icert:hover { text-decoration: none; }

    /* Layout Helpers */
    .icert-row { display: flex; flex-wrap: wrap; margin: 0 -15px; }
    .icert-col { flex: 0 0 50%; max-width: 50%; padding: 0 15px; margin-bottom: 15px; }
    @media (max-width: 768px) {
        .icert-col { flex: 0 0 100%; max-width: 100%; }
        .icert-card-header { flex-direction: column; align-items: flex-start; gap: 10px; }
        .icert-card-header button { width: 100%; }
        .icert-nav-tabs { overflow-x: auto; white-space: nowrap; flex-wrap: nowrap; }
    }

    /* Status Dot */
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        background: var(--icert-light);
        color: var(--icert-secondary);
    }
    .status-badge.active { background: #d4edda; color: #155724; }
    .status-badge.pending { background: #fff3cd; color: #856404; }

    /* Utility */
    .mt-3 { margin-top: 1rem; }
    .mb-3 { margin-bottom: 1rem; }
    .text-center { text-align: center; }
    .d-none { display: none; }
    .relative { position: relative; }
    
    .icert-input-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .icert-input-actions {
        display: flex;
        gap: 5px;
    }

    /* Custom Checkbox */
    .icert-checkbox {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 15px;
        background: #fff5f5;
        border: 1px solid #fed7d7;
        border-radius: 6px;
        color: #c53030;
    }
    .icert-checkbox input { margin-top: 5px; }
</style>
{/literal}

<div class="icert-module">

    <!-- Messages -->
    {if $actionFeedback.message}
        <div class="alert alert-{$actionFeedback.type|default:'info'} mb-3">
            <i class="fas fa-{if $actionFeedback.type=='success'}check-circle{elseif $actionFeedback.type=='danger'}exclamation-circle{else}info-circle{/if}"></i>
            {$actionFeedback.message}
        </div>
    {/if}
    {if $statusError}
        <div class="alert alert-warning mb-3"><i class="fas fa-exclamation-triangle"></i> {$statusError}</div>
    {/if}

    <!-- Main Logic -->
    {if $status == "Active" and !empty($certInfo.cert)}
        <!-- Issued Certificate Layout -->
        <div class="icert-card">
            <div class="icert-card-header">
                <h3><i class="fas fa-shield-alt text-success"></i> {$domain}</h3>
                <span class="status-badge active">{$statusInfo.ssl_status|default:'Active'}</span>
            </div>
            
            <!-- Tabs Navigation -->
            <ul class="nav nav-tabs icert-nav-tabs" role="tablist">
                <li role="presentation" class="active icert-nav-item"><a href="#install" class="icert-nav-link active" aria-controls="install" role="tab" data-toggle="tab"><i class="fas fa-download"></i> اطلاعات گواهینامه SSL</a></li>
                <li role="presentation" class="icert-nav-item"><a href="#details" class="icert-nav-link" aria-controls="details" role="tab" data-toggle="tab"><i class="fas fa-info-circle"></i> جزئیات سرویس</a></li>
                <li role="presentation" class="icert-nav-item"><a href="#reissue" class="icert-nav-link" aria-controls="reissue" role="tab" data-toggle="tab"><i class="fas fa-redo"></i> صدور مجدد</a></li>
                <li role="presentation" class="icert-nav-item"><a href="#advanced" class="icert-nav-link" aria-controls="advanced" role="tab" data-toggle="tab"><i class="fas fa-shield-alt"></i> عملیات پیشرفته</a></li>
            </ul>

            <div class="tab-content icert-card-body">
                <!-- Tab: Install / Certificate Info -->
                <div role="tabpanel" class="tab-pane active" id="install">
                    <div class="icert-row" style="align-items: center; justify-content: space-between; margin-bottom: 20px;">
                        <h4 style="margin:0;">فایل‌های گواهینامه شما</h4>
                        <button class="btn btn-icert btn-icert-success" onclick="downloadAllCertificates()"><i class="fas fa-file-archive"></i> دانلود همه (ZIP)</button>
                    </div>

                    <div class="form-group mb-3">
                        <div class="icert-input-header">
                            <label class="m-0">گواهینامه (CRT)</label>
                            <div class="icert-input-actions">
                                <button class="btn btn-sm btn-default" onclick="copyToClipboard('cert_code')">کپی <i class="fas fa-copy"></i></button>
                                <button class="btn btn-sm btn-primary" onclick="downloadContent('cert_code', '{$domain}.txt')">دانلود <i class="fas fa-download"></i></button>
                            </div>
                        </div>
                        <textarea id="cert_code" class="form-control icert-form-control code-area" rows="6" readonly>{$certInfo.cert}</textarea>
                    </div>

                    <div class="form-group mb-3">
                        <div class="icert-input-header">
                            <label class="m-0">کدهای میانی (CA-Bundle)</label>
                            <div class="icert-input-actions">
                                <button class="btn btn-sm btn-default" onclick="copyToClipboard('ca_code')">کپی <i class="fas fa-copy"></i></button>
                                <button class="btn btn-sm btn-primary" onclick="downloadContent('ca_code', '{$domain}-ca.txt')">دانلود <i class="fas fa-download"></i></button>
                            </div>
                        </div>
                        <textarea id="ca_code" class="form-control icert-form-control code-area" rows="6" readonly>{$certInfo.intermediate}</textarea>
                    </div>
                    
                    {if $certInfo.root}
                    <div class="form-group mb-3">
                        <div class="icert-input-header">
                            <label class="m-0">گواهی ریشه (Root)</label>
                            <div class="icert-input-actions">
                                <button class="btn btn-sm btn-default" onclick="copyToClipboard('root_code')">کپی <i class="fas fa-copy"></i></button>
                                <button class="btn btn-sm btn-primary" onclick="downloadContent('root_code', '{$domain}-root.txt')">دانلود <i class="fas fa-download"></i></button>
                            </div>
                        </div>
                        <textarea id="root_code" class="form-control icert-form-control code-area" rows="6" readonly>{$certInfo.root}</textarea>
                    </div>
                    {/if}
                </div>

                <!-- Tab: Details -->
                <div role="tabpanel" class="tab-pane" id="details">
                    <div class="icert-row" style="font-size: 0.95rem;">
                        <div class="icert-col"><strong>دامنه:</strong> {$domain}</div>
                        <div class="icert-col"><strong>سرویس دهنده:</strong> SSL Service</div>
                        <div class="icert-col"><strong>وضعیت اعتبارسنجی:</strong> <span class="label label-success">تایید شده</span></div>
                        <div class="icert-col"><strong>الگوریتم رمزنگاری:</strong> SHA256 / RSA</div>
                        <div class="icert-col"><strong>تاریخ صدور:</strong> {$statusInfo.create_date|default:'-'}</div>
                        <div class="icert-col"><strong>تاریخ انقضا:</strong> {$statusInfo.expire_date|default:'-'}</div>
                        <div class="icert-col"><strong>صادرکننده:</strong> {$statusInfo.issuer|default:'-'}</div>
                    </div>
                </div>

                <!-- Tab: Reissue -->
                <div role="tabpanel" class="tab-pane" id="reissue">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-circle"></i> صدور مجدد (Reissue) زمانی استفاده می‌شود که کلید خصوصی خود را گم کرده‌اید یا سرور خود را تغییر داده‌اید. این عملیات رایگان است.
                    </div>
                    <form method="post" action="clientarea.php?action=productdetails&id={$serviceId}">
                        <input type="hidden" name="icert_action" value="reissue">
                        <div class="form-group">
                            <label for="reissue_csr">کد CSR جدید</label>
                            <textarea name="csr" id="reissue_csr" rows="8" class="form-control icert-form-control code-area" required placeholder="-----BEGIN CERTIFICATE REQUEST-----..."></textarea>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-inline">
                                <input type="checkbox" name="www_san" value="1" checked> شامل کردن www.{$domain}
                            </label>
                        </div>
                        <button type="submit" class="btn btn-icert btn-icert-warning"><i class="fas fa-redo"></i> درخواست صدور مجدد</button>
                    </form>
                </div>

                <!-- Tab: Advanced -->
                <div role="tabpanel" class="tab-pane" id="advanced">
                    <div class="icert-choice-box" style="border-color: #dc3545; background: #fff5f5;">
                        <i class="fas fa-trash-alt" style="color: #dc3545; font-size: 30px; margin-bottom: 15px;"></i>
                        <h4 class="text-danger">لغو گواهینامه / Revoke</h4>
                        <p>این عملیات غیرقابل بازگشت است و گواهینامه شما فوراً باطل خواهد شد.</p>
                        
                        <form method="post" action="clientarea.php?action=productdetails&id={$serviceId}" style="max-width: 400px; margin: 20px auto;">
                            <input type="hidden" name="icert_action" value="revoke">
                            <input type="hidden" name="revoke_confirm" value="1">
                            <div class="form-group">
                                <input type="text" id="revoke_confirm_text" class="form-control icert-form-control text-center" placeholder="تایپ کنید: لغو کن" onkeyup="document.getElementById('revoke-btn').disabled = this.value !== 'لغو کن'">
                            </div>
                            <button id="revoke-btn" type="submit" class="btn btn-icert btn-icert-danger btn-block" disabled>تایید و لغو نهایی</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    {elseif $status == "Active" and empty($certInfo.cert) and $statusInfo.ssl_status_raw and $statusInfo.ssl_status_raw|lower != 'incomplete' and $statusInfo.ssl_status_raw|lower != 'pending_configuration' and $statusInfo.ssl_status_raw|lower != 'awaiting configuration'}
        
        <!-- Processing State -->
        <div class="icert-card text-center" style="padding: 50px 20px;">
            <i class="fas fa-cog fa-spin fa-3x text-info mb-3"></i>
            <h3 class="mb-3">مرحله بررسی ایمیل</h3>
            <p class="text-muted">وضعیت فعلی: <span class="label label-info">{$statusInfo.ssl_status}</span></p>
            <p style="max-width: 600px; margin: 0 auto 20px;">
                پیکربندی گواهینامه انجام شده است. اگر روش ایمیل را انتخاب کرده‌اید، لطفاً صندوق ورودی خود (شامل پوشه اسپم) را بررسی کنید. برای روش‌های DNS/File، لطفاً رکوردهای مربوطه را ایجاد کنید. پس از verify بر روی دکمه به روز رسانی کلیک کنید.
            </p>
            <button class="btn btn-icert btn-icert-outline" onclick="location.reload();"><i class="fas fa-sync"></i> به روز رسانی وضعیت</button>
        </div>

    {elseif $status == "Active" and empty($certInfo.cert)}
        
        <!-- Configuration Wizard -->
        <div id="config-wizard">
            <div class="icert-stepper">
                <div class="icert-stepper-item active" id="step1">
                    <div class="icert-stepper-icon">1</div>
                    <span class="icert-stepper-label">CSR</span>
                </div>
                <div class="icert-stepper-item" id="step2">
                    <div class="icert-stepper-icon">2</div>
                    <span class="icert-stepper-label">جزئیات</span>
                </div>
                <div class="icert-stepper-item" id="step3">
                    <div class="icert-stepper-icon">3</div>
                    <span class="icert-stepper-label">صدور</span>
                </div>
            </div>

            <!-- CHOICE: Generate vs Paste -->
            <div class="icert-card" id="csr-choice-card">
                <div class="icert-card-header"><h3>شروع پیکربندی</h3></div>
                <div class="icert-card-body">
                    <div class="icert-choice-grid">
                        <div class="icert-choice-box" onclick="showView('pasteCsr')">
                            <i class="fas fa-code icert-choice-icon"></i>
                            <div class="icert-choice-title">CSR آماده دارم</div>
                            <div class="icert-choice-desc">اگر قبلاً کد CSR را در سرور خود تولید کرده‌اید.</div>
                        </div>
                        <div class="icert-choice-box" onclick="showView('generateCsr')">
                            <i class="fas fa-magic icert-choice-icon"></i>
                            <div class="icert-choice-title">تولید آنلاین CSR</div>
                            <div class="icert-choice-desc">تولید امن CSR و کلید خصوصی در مرورگر (پیشنهادی).</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- GENERATOR FORM -->
            <div id="generator-card" class="icert-card d-none">
                <div class="icert-card-header">
                    <h3>تولید آنلاین CSR</h3>
                    <button class="btn btn-sm btn-default" onclick="showView('reset')">بازگشت</button>
                </div>
                <div class="icert-card-body">
                    <form id="csr-generator-form">
                        <div class="icert-row">
                            <div class="icert-col">
                                <div class="form-group">
                                    <label>نام دامنه (Common Name)</label>
                                    <input type="text" class="form-control icert-form-control" id="gen_cn" value="{$domain}" required dir="ltr" style="text-align: left;">
                                    <small class="text-muted">مثال: example.com یا *.example.com</small>
                                </div>
                            </div>
                            <div class="icert-col">
                                <div class="form-group">
                                    <label>سازمان (Organization)</label>
                                    <input type="text" class="form-control icert-form-control" id="gen_o" placeholder="نام شرکت یا شخص">
                                </div>
                            </div>
                        </div>
                        <div class="icert-row">
                            <div class="icert-col">
                                <div class="form-group">
                                    <label>کشور</label>
                                    <select id="gen_c" class="form-control icert-form-control">
                                        <option value="IR">ایران (IR)</option>
                                        <option value="US">United States (US)</option>
                                        <option value="TR">Turkey (TR)</option>
                                        <option value="DE">Germany (DE)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="icert-col">
                                <div class="form-group">
                                    <label>استان / ایالت</label>
                                    <input type="text" class="form-control icert-form-control" id="gen_st">
                                </div>
                            </div>
                        </div>
                        <div class="icert-row">
                            <div class="icert-col">
                                <div class="form-group">
                                    <label>شهر</label>
                                    <input type="text" class="form-control icert-form-control" id="gen_l">
                                </div>
                            </div>
                            <div class="icert-col">
                                <div class="form-group">
                                    <label>واحد سازمانی (اختیاری)</label>
                                    <input type="text" class="form-control icert-form-control" id="gen_ou" value="IT">
                                </div>
                            </div>
                        </div>
                        <div class="icert-row">
                            <div class="icert-col">
                                <div class="form-group">
                                    <label>الگوریتم رمزنگاری</label>
                                    <select id="gen_keysize" class="form-control icert-form-control">
                                        <option value="2048">RSA 2048-bit (استاندارد)</option>
                                        <option value="4096">RSA 4096-bit (بسیار امن)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="icert-col">
                                <div class="form-group">
                                    <label>نام‌های جایگزین (SANs)</label>
                                    <input type="text" class="form-control icert-form-control" id="gen_san" placeholder="mail.site.com, blog.site.com" dir="ltr" style="text-align: left;">
                                </div>
                            </div>
                        </div>

                        <div class="text-right mt-3">
                            <button type="submit" class="btn btn-icert btn-icert-primary"><i class="fas fa-cogs"></i> تولید CSR و کلید خصوصی</button>
                        </div>
                    </form>

                    <!-- RESULTS -->
                    <div id="generator-results" class="d-none mt-3">
                        <div class="alert alert-success">کدهای شما با موفقیت تولید شدند. لطفاً کلید خصوصی را حتماً دانلود کنید.</div>
                        
                        <div class="form-group mb-3">
                            <div class="icert-input-header">
                                <label class="m-0 text-danger" style="font-weight: bold;">کلید خصوصی (Private Key) - محرمانه</label>
                                <div class="icert-input-actions">
                                    <button class="btn btn-sm btn-default" onclick="copyToClipboard('key-output')">کپی <i class="fas fa-copy"></i></button>
                                </div>
                            </div>
                            <textarea id="key-output" class="form-control icert-form-control code-area" rows="8" readonly></textarea>
                        </div>
                        
                        <div class="text-center mb-3">
                             <button class="btn btn-icert btn-icert-danger btn-lg" onclick="downloadPrivateKey()"><i class="fas fa-download"></i> دانلود فایل کلید خصوصی</button>
                        </div>

                        <div class="icert-checkbox mt-3" style="text-align: right;">
                            <input type="checkbox" id="confirm-key-saved" onchange="toggleConfigFromGen(this)">
                            <div>
                                <strong>تاییدیه امنیتی:</strong><br>
                                من تایید می‌کنم که Private Key را دانلود و در جای امنی ذخیره کرده‌ام. مسئولیت نگهداری این کلید با من است.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CONFIG FORM -->
            <div id="config-card" class="icert-card d-none">
                <div class="icert-card-header">
                    <h3>نهایی سازی سفارش</h3>
                </div>
                <div class="icert-card-body">
                    <form method="post" action="clientarea.php?action=productdetails&id={$serviceId}">
                        <input type="hidden" name="icert_action" value="configure">
                        
                        <div class="form-group">
                            <label>کد CSR</label>
                            <textarea name="csr" id="csr" rows="8" class="form-control icert-form-control code-area" required placeholder="-----BEGIN CERTIFICATE REQUEST-----..."></textarea>
                            <small class="text-muted">کد CSR تولید شده یا کدی که از سرور خود دریافت کرده‌اید را اینجا قرار دهید.</small>
                        </div>

                        <div class="icert-row">
                            <div class="icert-col">
                                <div class="form-group">
                                    <label>روش احراز هویت (Validation)</label>
                                    <select name="verification_method" id="verification_method" class="form-control icert-form-control" onchange="toggleApproverEmail(this.value)">
                                        <option value="ADMIN">از طریق ایمیل (Email)</option>
                                        <option value="FILE">فایل متنی (HTTP File Upload)</option>
                                        <option value="DNS_CNAME">رکورد سی‌نیم (DNS CNAME)</option>
                                        <option value="DNS_TXT">رکورد متنی (DNS TXT)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="icert-col" id="approver_email_prefix_div">
                                <div class="form-group">
                                    <label>انتخاب ایمیل تایید کننده</label>
                                    <select name="approver_email_prefix" id="approver_email_prefix" class="form-control icert-form-control">
                                        <option value="admin">admin@{$domain|replace:'*.':''}</option>
                                        <option value="administrator">administrator@{$domain|replace:'*.':''}</option>
                                        <option value="hostmaster">hostmaster@{$domain|replace:'*.':''}</option>
                                        <option value="postmaster">postmaster@{$domain|replace:'*.':''}</option>
                                        <option value="webmaster">webmaster@{$domain|replace:'*.':''}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="icert-col d-none" id="approver_email_div">
                                <div class="form-group">
                                    <label>ایمیل جهت دریافت دستورالعمل</label>
                                    <input type="email" name="approver_email" id="approver_email" class="form-control icert-form-control">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <label class="checkbox-inline">
                                <input type="checkbox" name="www_san" value="1" checked> 
                                برای دامنه <strong>www.{$domain|replace:'*.':''}</strong> هم گواهینامه صادر شود (توصیه می‌شود)
                            </label>
                        </div>

                        <div class="text-center mt-3" style="border-top: 1px solid #eee; padding-top: 20px;">
                            <button type="submit" class="btn btn-icert btn-icert-primary btn-lg px-5"><i class="fas fa-check-circle"></i> ثبت نهایی و ارسال برای صدور</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    {else}
        <!-- Fallback / Loading -->
        <div class="alert alert-warning text-center">
            <h4><i class="fas fa-hourglass-start"></i> در انتظار فعال‌سازی سرویس</h4>
            <p>سرویس شما در حال حاضر در وضعیت <strong>{$status}</strong> قرار دارد. پس از فعال‌سازی نهایی، گزینه‌های پیکربندی نمایش داده خواهند شد.</p>
        </div>
    {/if}

</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jsrsasign/10.8.6/jsrsasign-all-min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

{literal}
<script>
    // View Management
    function showView(viewName) {
        if (viewName === 'reset') {
            document.getElementById('csr-choice-card').classList.remove('d-none');
            document.getElementById('generator-card').classList.add('d-none');
            document.getElementById('config-card').classList.add('d-none');
            // reset stepper
            document.getElementById('step2').classList.remove('active');
            return;
        }

        document.getElementById('csr-choice-card').classList.add('d-none');
        
        if (viewName === 'pasteCsr') {
            document.getElementById('config-card').classList.remove('d-none');
        } else if (viewName === 'generateCsr') {
            document.getElementById('generator-card').classList.remove('d-none');
        }
        
        document.getElementById('step2').classList.add('active');
    }

    // Toggle Config View based on Checkbox
    function toggleConfigFromGen(checkbox) {
        var configCard = document.getElementById('config-card');
        if (checkbox.checked) {
            configCard.classList.remove('d-none');
            configCard.scrollIntoView({ behavior: "smooth" });
        } else {
            configCard.classList.add('d-none');
        }
    }

    // Email/Method Toggle
    function toggleApproverEmail(method) {
        var prefixDiv = document.getElementById('approver_email_prefix_div');
        var emailDiv = document.getElementById('approver_email_div');
        
        if (method === 'ADMIN') {
            prefixDiv.classList.remove('d-none');
            emailDiv.classList.add('d-none');
        } else {
            prefixDiv.classList.add('d-none');
            emailDiv.classList.remove('d-none');
        }
    }

    // Copy to Clipboard
    function copyToClipboard(elementId) {
        var textarea = document.getElementById(elementId);
        textarea.select();
        try {
            document.execCommand('copy');
            // Use a toast or simpler alert?
            // alert('کپی شد!'); 
            // Better: change button icon momentarily
            var btn = document.activeElement;
            var originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(function(){ btn.innerHTML = originalHtml; }, 1500);
        } catch (err) {
            alert('خطا در کپی کردن!');
        }
    }

    // Downloads
    function downloadContent(elementId, filename) {
        var content = document.getElementById(elementId).value;
        if (!content) return;
        var element = document.createElement('a');
        element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(content));
        element.setAttribute('download', filename);
        element.style.display = 'none';
        document.body.appendChild(element);
        element.click();
        document.body.removeChild(element);
    }
{/literal} 
    function downloadAllCertificates() {
        if (typeof JSZip === 'undefined') {
            alert('Library JSZip not loaded.');
            return;
        }
        var zip = new JSZip();
        var domain = "{$domain}";
        
        var cert = document.getElementById('cert_code') ? document.getElementById('cert_code').value : '';
        var ca = document.getElementById('ca_code') ? document.getElementById('ca_code').value : '';
        var root = document.getElementById('root_code') ? document.getElementById('root_code').value : '';
        var key = document.getElementById('key-output') ? document.getElementById('key-output').value : ''; // If user is on generator page

        if (cert) zip.file(domain + ".txt", cert);
        if (ca) zip.file(domain + "-ca.txt", ca);
        if (root) zip.file(domain + "-root.txt", root);
        if (key) zip.file(domain + ".key", key); 
        
        zip.generateAsync({ type:"blob" }).then(function(content) {
            var url = window.URL.createObjectURL(content);
            var element = document.createElement('a');
            element.href = url;
            element.download = domain + "-ssl-bundle.zip";
            element.style.display = "none";
            document.body.appendChild(element);
            element.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(element);
        });
    }

    function downloadPrivateKey() {
        var key = document.getElementById('key-output').value;
        if(key) downloadContent('key-output', '{$domain}.key');
    }
{literal}
    // Initialize Logic
    document.addEventListener('DOMContentLoaded', function() {
        // Method toggle init
        var methodSelect = document.getElementById('verification_method');
        if (methodSelect) {
            toggleApproverEmail(methodSelect.value);
        }

        // CSR Generator
        var genForm = document.getElementById('csr-generator-form');
        if (genForm) {
            genForm.addEventListener('submit', function(e) {
                e.preventDefault();
                var cn = document.getElementById('gen_cn').value;
                if (!cn) { alert('Domain name required'); return; }
                
                var c = document.getElementById('gen_c').value;
                var st = document.getElementById('gen_st').value || "Tehran";
                var l = document.getElementById('gen_l').value || "Tehran";
                var o = document.getElementById('gen_o').value || cn;
                var ou = document.getElementById('gen_ou').value || "IT";
                
                var subject = "/C=" + c + "/ST=" + st + "/L=" + l + "/O=" + o + "/OU=" + ou + "/CN=" + cn;
                var keySize = parseInt(document.getElementById('gen_keysize').value);
                var san = document.getElementById('gen_san').value;

                try {
                    var keypair = KEYUTIL.generateKeypair("RSA", keySize);
                    var options = { 
                        subject: { str: subject }, 
                        sbjprvkey: keypair.prvKeyObj, 
                        sbjpubkey: keypair.pubKeyObj, 
                        sigalg: "SHA256withRSA" 
                    };
                     if (san && san.trim() !== '') {
                        var sanArray = san.split(',').map(function(item) {
                            return { dns: item.trim() };
                        });
                        options.ext = [
                            { subjectAltName: { array: sanArray } }
                        ];
                    }

                    var csr = KJUR.asn1.csr.CSRUtil.newCSRPEM(options);
                    document.getElementById('csr').value = csr;
                    document.getElementById('key-output').value = KEYUTIL.getPEM(keypair.prvKeyObj, "PKCS8PRV");
                    
                    document.getElementById('generator-results').classList.remove('d-none');
                    document.getElementById('generator-results').scrollIntoView({ behavior: "smooth" });
                    
                    // Reset confirm
                    var confirmBox = document.getElementById('confirm-key-saved');
                    if (confirmBox) {
                        confirmBox.checked = false;
                        document.getElementById('config-card').classList.add('d-none');
                    }
                } catch(ex) {
                    alert("Error generating CSR: " + ex);
                }
            });
        }
{/literal}
        // Restore Tabs if needed
        var lastAction = '{$lastAction|default:''}';
{literal}
        if (typeof jQuery !== 'undefined') {
             if (lastAction === 'configure') {
                 // Auto show install tab if configure success, but wait, usually default is active
                 jQuery('.nav-tabs a[href="#install"]').tab('show');
             } else if (lastAction === 'reissue') {
                 jQuery('.nav-tabs a[href="#reissue"]').tab('show');
             } else if (lastAction === 'revoke') {
                 jQuery('.nav-tabs a[href="#advanced"]').tab('show');
             }
        }
    });

</script>
{/literal}
