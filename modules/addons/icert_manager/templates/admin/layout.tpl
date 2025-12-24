<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>iCert Reseller Manager</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #007bff;
            --sidebar-bg: #2c3e50;
            --sidebar-text: #ecf0f1;
            --sidebar-active-bg: #34495e;
            --content-bg: #f4f6f9;
            --card-bg: #ffffff;
            --card-shadow: 0 4px 12px rgba(0,0,0,0.08);
            --text-color: #333;
            --heading-color: #2c3e50;
        }
        .icert-admin-panel {
            display: flex;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--content-bg);
            border-radius: 8px;
            overflow: hidden;
        }
        .icert-sidebar {
            width: 240px;
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            padding: 20px 0;
            flex-shrink: 0;
        }
        .icert-sidebar .logo {
            text-align: center;
            padding: 0 20px 20px 20px;
            font-size: 24px;
            font-weight: 600;
            color: #fff;
            border-bottom: 1px solid var(--sidebar-active-bg);
        }
        .icert-sidebar .logo i {
            margin-right: 10px;
        }
        .icert-sidebar .nav-menu {
            list-style: none;
            padding: 20px 0;
            margin: 0;
        }
        .icert-sidebar .nav-menu a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 16px;
            transition: background-color 0.3s, color 0.3s;
        }
        .icert-sidebar .nav-menu a i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }
        .icert-sidebar .nav-menu .active a, .icert-sidebar .nav-menu a:hover {
            background-color: var(--sidebar-active-bg);
            color: #fff;
        }
        .icert-main-content {
            flex-grow: 1;
            padding: 30px;
        }
        .icert-card {
            background-color: var(--card-bg);
            border-radius: 8px;
            box-shadow: var(--card-shadow);
            padding: 25px;
            margin-bottom: 25px;
        }
        .icert-card-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .icert-card-header h2 {
            font-size: 22px;
            margin: 0;
            color: var(--heading-color);
        }
        .icert-card-header h2 i {
            margin-right: 10px;
            color: var(--primary-color);
        }
        .info-widget {
            display: flex; align-items: center; background: #f8f9fa; padding: 20px; border-radius: 8px;
        }
        .info-widget .icon { font-size: 2em; margin-right: 20px; color: var(--primary-color); }
        .info-widget-content .text { margin: 0; color: #6c757d; }
        .info-widget-content .value { margin: 0; font-size: 1.75em; font-weight: 600; }
        .status-dot { height: 12px; width: 12px; border-radius: 50%; display: inline-block; margin-right: 8px; }
        .status-success { background-color: #28a745; }
        .status-danger { background-color: #dc3545; }
        .status-warning { background-color: #ffc107; }
        .form-horizontal .form-group {
            display: flex; align-items: center; margin-bottom: 20px;
        }
        .form-horizontal .control-label {
            width: 200px; text-align: right; margin-right: 20px; font-weight: 600;
        }
        .form-horizontal .form-control {
            flex-grow: 1;
        }
        .log-table .details-btn { cursor: pointer; color: var(--primary-color); }
        #logDetailModal .modal-body pre { background-color: #2d2d2d; color: #ccc; padding: 15px; border-radius: 4px; max-height: 400px; }
    </style>
</head>
<body>

<div class="icert-admin-panel">
    <div class="icert-sidebar">
        <div class="logo"><i class="fas fa-shield-alt"></i> iCert Panel</div>
        <ul class="nav-menu">
            <li class="{if $data.active_action == 'dashboard'}active{/if}">
                <a href="{$data.module_link}&action=dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            </li>
            <li class="{if $data.active_action == 'settings'}active{/if}">
                <a href="{$data.module_link}&action=settings"><i class="fas fa-cog"></i> Settings</a>
            </li>
            <li class="{if $data.active_action == 'log'}active{/if}">
                <a href="{$data.module_link}&action=log"><i class="fas fa-clipboard-list"></i> API Log</a>
            </li>
            <li class="{if $data.active_action == 'import'}active{/if}">
                <a href="{$data.module_link}&action=import"><i class="fas fa-cloud-download-alt"></i> {$LANG.icert_manager_import_products}</a>
            </li>
        </ul>
    </div>

    <div class="icert-main-content">

        {if $data.active_action == 'dashboard'}
            <div class="icert-card">
                <div class="icert-card-header"><h2><i class="fas fa-chart-bar"></i> Dashboard Overview</h2></div>
                {if $data.error_message}<div class="alert alert-danger">{$data.error_message}</div>{/if}
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-widget">
                            <div class="icon"><i class="fas fa-wallet"></i></div>
                            <div class="info-widget-content"><p class="text">Account Balance</p><p class="value">{$data.balance}</p></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-widget">
                            <div class="icon"><i class="fas fa-wifi"></i></div>
                            <div class="info-widget-content"><p class="text">API Status</p><p class="value">{$data.connection_status}</p></div>
                        </div>
                    </div>
                </div>
            </div>

        {elseif $data.active_action == 'settings'}
            <div class="icert-card">
                <div class="icert-card-header"><h2><i class="fas fa-key"></i> API Settings</h2></div>
                {if $data.settings_saved}<div class="alert alert-success">Settings saved successfully!</div>{/if}
                <form action="{$data.module_link}&action=settings" method="post" class="form-horizontal">
                    <div class="form-group"><label for="api_hostname" class="control-label">API Hostname</label><input type="text" name="api_hostname" id="api_hostname" class="form-control" value="{$data.api_hostname}" placeholder="api.icert.ca"></div>
                    <div class="form-group"><label for="api_key" class="control-label">API Key</label><input type="password" name="api_key" id="api_key" class="form-control" value="{$data.api_key}"></div>
                    <div class="form-group"><label for="auth_id_email" class="control-label">Authentication Email</label><input type="text" name="auth_id_email" id="auth_id_email" class="form-control" value="{$data.auth_id_email}"></div>
                    <div class="form-group"><label class="control-label">Enable API Logging</label><div class="checkbox"><label><input type="checkbox" name="enable_logging" {if $data.enable_logging}checked{/if}></label></div></div>
                    <div class="form-group"><label class="control-label"></label><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button></div>
                </form>
            </div>

        {elseif $data.active_action == 'log'}
            <div class="icert-card">
                <div class="icert-card-header"><h2><i class="fas fa-history"></i> API Activity Log</h2></div>
                <form method="get" action="{$data.module_link}&action=log" class="form-inline" style="margin-bottom: 20px;"><input type="hidden" name="module" value="icert_manager"><input type="hidden" name="action" value="log"><div class="form-group"><label for="start_date">From:</label><input type="date" name="start_date" id="start_date" class="form-control" value="{$data.start_date}"></div><div class="form-group" style="margin-left:15px;"><label for="end_date">To:</label><input type="date" name="end_date" id="end_date" class="form-control" value="{$data.end_date}"></div><button type="submit" class="btn btn-primary" style="margin-left:15px;"><i class="fas fa-filter"></i> Filter</button></form>
                <table class="table table-striped log-table">
                    <thead><tr><th>Date</th><th>Severity</th><th>Action</th><th class="text-center">Details</th></tr></thead>
                    <tbody>
                    {foreach from=$data.logs item=log}
                        <tr>
                            <td>{$log->date|date_format:"%Y-%m-%d %H:%M:%S"}</td>
                            <td>
                                {if $log->severity == 'ERROR'}
                                    <span class="label label-danger">ERROR</span>
                                {elseif $log->severity == 'WARNING'}
                                    <span class="label label-warning">WARNING</span>
                                {else}
                                    <span class="label label-info">INFO</span>
                                {/if}
                            </td>
                            <td>{$log->action}</td>
                            <td class="text-center"><a class="details-btn" data-toggle="modal" data-target="#logDetailModal" data-request="{$log->request|escape:'html'}" data-response="{$log->response|escape:'html'}"><i class="fas fa-eye"></i> View</a></td>
                        </tr>
                        {foreachelse}
                        <tr><td colspan="3" class="text-center">No log entries found.</td></tr>
                    {/foreach}
                    </tbody>
                </table>
                <nav><ul class="pager"><li class="{if $data.page <= 1}disabled{/if}"><a href="{$data.module_link}&action=log&page={$data.page - 1}&start_date={$data.start_date}&end_date={$data.end_date}"><i class="fas fa-arrow-left"></i> Previous</a></li><li class="{if !$data.hasNextPage}disabled{/if}"><a href="{$data.module_link}&action=log&page={$data.page + 1}&start_date={$data.start_date}&end_date={$data.end_date}">Next <i class="fas fa-arrow-right"></i></a></li></ul></nav>
            </div>
        {elseif $data.active_action == 'import'}
            <div class="icert-card">
                <div class="icert-card-header"><h2><i class="fas fa-cloud-download-alt"></i> {$LANG.icert_manager_import_products}</h2></div>
                
                {if $data.import_success}
                    <div class="alert alert-success">{$LANG.icert_manager_import_success}</div>
                    {if isset($data.import_message)}<div class="alert alert-info">{$data.import_message}</div>{/if}
                {/if}
                
                {if $data.import_error}
                    <div class="alert alert-danger">{$data.import_error}</div>
                {/if}
                
                <p>{$LANG.icert_manager_import_desc}</p>

                <form action="{$data.module_link}&action=import" method="post">
                    <div class="row" style="margin-bottom:15px;">
                        <div class="col-sm-4">
                            <label>{$LANG.icert_manager_margin_percent}</label>
                            <input type="number" step="0.01" min="0" class="form-control" name="margin_percent" value="{$data.margin_percent|default:0}">
                            <small class="text-muted">{$LANG.icert_manager_margin_hint}</small>
                        </div>
                    </div>

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th width="50" class="text-center"><input type="checkbox" id="selectAll"></th>
                                <th>{$LANG.icert_manager_product_name}</th>
                                <th>{$LANG.icert_manager_product_id}</th>
                                <th>{$LANG.icert_manager_product_price}</th>
                                <th>{$LANG.icert_manager_product_status}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {foreach from=$data.products item=product}
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" name="import_products[]" value="{$product.id}" class="product-checkbox" {if $product.already_imported}disabled{/if}>
                                    </td>
                                    <td>{$product.name}</td>
                                    <td>{$product.id}</td>
                            <td>
                                        {if isset($product.formatted_price_with_symbol)}
                                            {$product.formatted_price_with_symbol}
                                        {elseif isset($product.price)}
                                            {$product.price|number_format:2:".":","}
                                        {elseif isset($product.cost)}
                                            {$product.cost|number_format:2:".":","}
                                        {else}-{/if}
                                    </td>
                                    <td>
                                        {if $product.already_imported}
                                            <span class="label label-success">{sprintf($LANG.icert_manager_product_exists, $product.whmcs_product_id)}</span>
                                        {else}
                                            <span class="label label-default">{$LANG.icert_manager_product_new}</span>
                                        {/if}
                                    </td>
                                </tr>
                            {foreachelse}
                                <tr>
                                    <td colspan="5" class="text-center">{$LANG.icert_manager_no_products}</td>
                                </tr>
                            {/foreach}
                        </tbody>
                    </table>
                    
                    {if $data.products}
                        <button type="submit" class="btn btn-primary"><i class="fas fa-download"></i> {$LANG.icert_manager_import_btn}</button>
                        <button type="submit" name="update_prices" value="1" class="btn btn-default"><i class="fas fa-sync"></i> {$LANG.icert_manager_update_prices_btn}</button>
                        <button type="submit" name="reset_custom_fields" value="1" class="btn btn-warning" onclick="return confirm('Are you sure you want to reset custom fields names and descriptions for ALL iCert products? This process is irreversible.')"><i class="fas fa-edit"></i> Reset Fields & Custom Fields</button>
                    {/if}
                </form>
            </div>
            
            <script>
                document.getElementById('selectAll').addEventListener('change', function() {
                    var checkboxes = document.getElementsByClassName('product-checkbox');
                    for (var i = 0; i < checkboxes.length; i++) {
                        if (!checkboxes[i].disabled) {
                            checkboxes[i].checked = this.checked;
                        }
                    }
                });
            </script>
        {/if}

    </div>
</div>

<div class="modal fade" id="logDetailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Log Details</h4>
            </div>
            <div class="modal-body">
                <h4>Request</h4>
                <pre id="logRequest"></pre>
                <h4>Response</h4>
                <pre id="logResponse"></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('#logDetailModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var request = button.data('request');
        var response = button.data('response');
        var modal = $(this);

        function formatLogData(data) {
            if (typeof data === 'object' && data !== null) {
                return JSON.stringify(data, null, 2);
            }
            try {
                var json = JSON.parse(data);
                return JSON.stringify(json, null, 2);
            } catch (e) {
                return data;
            }
        }

        modal.find('#logRequest').text(formatLogData(request));
        modal.find('#logResponse').text(formatLogData(response));
    });
</script>

</body>
</html>
