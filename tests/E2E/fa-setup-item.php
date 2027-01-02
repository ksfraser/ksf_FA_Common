<?php
// Usage: php fa-setup-item.php /var/www/html 0 <action> ...args
$path_to_root = $argv[1] ?? '/var/www/html';
$company = (int)($argv[2] ?? 0);
$action = $argv[3] ?? '';
chdir($path_to_root);
include_once($path_to_root . '/config_db.php');
include_once($path_to_root . '/includes/db/connect_db.inc');
$c = $db_connections[$company];
$db = mysqli_connect($c['host'], $c['dbuser'], $c['dbpassword'], $c['dbname'], !empty($c['port']) ? (int)$c['port'] : 3306);
if (!$db) { echo json_encode(['ok'=>false,'error'=>'db connect','detail'=>mysqli_connect_error()]); exit(2); }
define('TB_PREF', $c['tbpref']);
$_SESSION['wa_current_user'] = (object)['cur_con' => $company, 'company' => $company, 'user' => 1];
$_SESSION['language'] = (object)['code' => 'en_US', 'encoding' => 'UTF-8'];
$SysPrefs = (object)['show_sql' => false, 'sql_trail' => false, 'go_debug' => 0, 'db_ok' => 1];
function check_db_error($msg, $sql, $exit = false) { if (mysqli_errno($GLOBALS['db']) !== 0) { echo json_encode(['ok'=>false,'error'=>$msg,'db'=>mysqli_error($GLOBALS['db']),'sql'=>$sql]); exit(2); } }
function html_specials_encode($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function set_ext_domain($d = null) {}

function ok($a = []) { echo json_encode(array_merge(['ok'=>true], $a)); exit; }
function fail($m, $a = []) { echo json_encode(array_merge(['ok'=>false,'error'=>$m], $a)); exit(2); }

if ($action === 'create_item') {
    $stockId = $argv[4] ?? '';
    $desc = $argv[5] ?? $stockId;
    $long = $argv[6] ?? $desc;
    $category = (int)($argv[7] ?? 1);
    $taxType = (int)($argv[8] ?? 1);
    $units = $argv[9] ?? 'each';
    $mb = $argv[10] ?? 'B';
    if ($stockId === '') fail('missing stock_id');
    $exists = db_query("SELECT stock_id FROM " . TB_PREF . "stock_master WHERE stock_id=" . db_escape($stockId), 'check item');
    if ($exists && db_num_rows($exists) > 0) ok(['stock_id'=>$stockId,'existed'=>true]);
    $cat = db_query("SELECT category_id,dflt_sales_act,dflt_inventory_act,dflt_cogs_act,dflt_adjustment_act,dflt_wip_act,dflt_dim1,dflt_dim2,dflt_no_sale,dflt_no_purchase,dflt_mb_flag,dflt_units,dflt_tax_type FROM " . TB_PREF . "stock_category WHERE category_id=$category", 'get category');
    if (!$cat || db_num_rows($cat) == 0) $cat = db_query("SELECT category_id,dflt_sales_act,dflt_inventory_act,dflt_cogs_act,dflt_adjustment_act,dflt_wip_act,dflt_dim1,dflt_dim2,dflt_no_sale,dflt_no_purchase,dflt_mb_flag,dflt_units,dflt_tax_type FROM " . TB_PREF . "stock_category ORDER BY category_id LIMIT 1", 'get any category');
    if (!$cat || db_num_rows($cat) == 0) fail('no stock category');
    $cRow = db_fetch_assoc($cat);
    $category = (int)$cRow['category_id'];
    $taxType = $taxType > 0 ? $taxType : (int)$cRow['dflt_tax_type'];
    $units = $units ?: (string)$cRow['dflt_units'];
    $mb = $mb ?: (string)$cRow['dflt_mb_flag'];
    $sql = "INSERT INTO " . TB_PREF . "stock_master (stock_id,category_id,tax_type_id,description,long_description,units,mb_flag,sales_account,inventory_account,cogs_account,adjustment_account,wip_account,dimension_id,dimension2_id,no_sale,no_purchase,editable,inactive)
        VALUES (" . db_escape($stockId) . ", $category, $taxType, " . db_escape($desc) . ", " . db_escape($long) . ", " . db_escape($units) . ", " . db_escape($mb) . ", "
        . db_escape($cRow['dflt_sales_act']) . ", " . db_escape($cRow['dflt_inventory_act']) . ", " . db_escape($cRow['dflt_cogs_act']) . ", " . db_escape($cRow['dflt_adjustment_act']) . ", " . db_escape($cRow['dflt_wip_act']) . ", "
        . (int)$cRow['dflt_dim1'] . ", " . (int)$cRow['dflt_dim2'] . ", " . (int)$cRow['dflt_no_sale'] . ", " . (int)$cRow['dflt_no_purchase'] . ", 0, 0)";
    db_query($sql, 'insert item');
    ok(['stock_id'=>$stockId,'category_id'=>$category]);
}

if ($action === 'set_price') {
    $stockId = $argv[4] ?? '';
    $salesType = (int)($argv[5] ?? 1);
    $currency = $argv[6] ?? 'USD';
    $price = (float)($argv[7] ?? 0);
    $r = db_query("SELECT id FROM " . TB_PREF . "prices WHERE stock_id=" . db_escape($stockId) . " AND sales_type_id=$salesType AND curr_abrev=" . db_escape($currency), 'find price');
    if ($r && db_num_rows($r) > 0) {
        $row = db_fetch_row($r);
        db_query("UPDATE " . TB_PREF . "prices SET price=$price WHERE id=" . (int)$row[0], 'update price');
        ok(['stock_id'=>$stockId,'price'=>$price,'currency'=>$currency,'updated'=>true]);
    }
    db_query("INSERT INTO " . TB_PREF . "prices (stock_id,sales_type_id,curr_abrev,price) VALUES (" . db_escape($stockId) . ",$salesType," . db_escape($currency) . ",$price)", 'insert price');
    ok(['stock_id'=>$stockId,'price'=>$price,'currency'=>$currency,'inserted'=>true]);
}

if ($action === 'receive') {
    $stockId = $argv[4] ?? '';
    $qty = (float)($argv[5] ?? 1);
    $stdCost = (float)($argv[6] ?? 1);
    $loc = $argv[7] ?? 'DEF';
    $ref = $argv[8] ?? ('E2E'.time());
    $date = date('Y-m-d');
    $type = 17; // ST_INVADJUST
    $transNo = (int)db_fetch_row(db_query("SELECT COALESCE(MAX(trans_no),0)+1 FROM " . TB_PREF . "stock_moves WHERE type=$type", 'next trans'))[0];
    db_query("INSERT INTO " . TB_PREF . "stock_moves (trans_no,stock_id,type,loc_code,tran_date,reference,qty,standard_cost) VALUES ($transNo," . db_escape($stockId) . ",$type," . db_escape($loc) . "," . db_escape($date) . "," . db_escape($ref) . ",$qty,$stdCost)", 'insert move');
    // ensure loc_stock row exists
    $ls = db_query("SELECT loc_code FROM " . TB_PREF . "loc_stock WHERE loc_code=" . db_escape($loc) . " AND stock_id=" . db_escape($stockId), 'loc_stock');
    if (!$ls || db_num_rows($ls) == 0) {
        db_query("INSERT INTO " . TB_PREF . "loc_stock (loc_code,stock_id,reorder_level) VALUES (" . db_escape($loc) . "," . db_escape($stockId) . ",0)", 'insert loc_stock');
    }
    ok(['stock_id'=>$stockId,'qty'=>$qty,'trans_no'=>$transNo,'ref'=>$ref,'loc'=>$loc]);
}

if ($action === 'add_pa_attribute') {
    $stockId = $argv[4] ?? '';
    $categoryCode = $argv[5] ?? 'e2e_attr';
    $categoryLabel = $argv[6] ?? 'E2E Attribute';
    $value = $argv[7] ?? 'yes';
    $valueSlug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $value));
    // category
    $r = db_query("SELECT id FROM " . TB_PREF . "product_attribute_categories WHERE code=" . db_escape($categoryCode), 'find pa cat');
    if ($r && db_num_rows($r) > 0) { $catId = (int)db_fetch_row($r)[0]; }
    else {
        db_query("INSERT INTO " . TB_PREF . "product_attribute_categories (code,label,description,sort_order,active) VALUES (" . db_escape($categoryCode) . "," . db_escape($categoryLabel) . ",'',0,1)", 'insert pa cat');
        $catId = db_insert_id();
    }
    // value
    $r = db_query("SELECT id FROM " . TB_PREF . "product_attribute_values WHERE category_id=$catId AND slug=" . db_escape($valueSlug), 'find pa val');
    if ($r && db_num_rows($r) > 0) { $valId = (int)db_fetch_row($r)[0]; }
    else {
        db_query("INSERT INTO " . TB_PREF . "product_attribute_values (category_id,value,slug,sort_order,active) VALUES ($catId," . db_escape($value) . "," . db_escape($valueSlug) . ",0,1)", 'insert pa val');
        $valId = db_insert_id();
    }
    // assignment
    $r = db_query("SELECT id FROM " . TB_PREF . "product_attribute_assignments WHERE stock_id=" . db_escape($stockId) . " AND category_id=$catId AND value_id=$valId", 'find pa assign');
    if (!$r || db_num_rows($r) == 0) {
        db_query("INSERT INTO " . TB_PREF . "product_attribute_assignments (stock_id,category_id,value_id,sort_order) VALUES (" . db_escape($stockId) . ",$catId,$valId,0)", 'insert pa assign');
    }
    ok(['stock_id'=>$stockId,'category_id'=>$catId,'value_id'=>$valId,'category_code'=>$categoryCode,'value'=>$value]);
}

fail('unknown action', ['action'=>$action]);
