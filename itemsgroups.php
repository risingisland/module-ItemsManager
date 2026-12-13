<?php
/**
 * Module Name: Item Groups
 * Module ID: itemsgroups
 * Description: Lists Items Manager groups with item count and layout, with a quick edit link.
 * Version: 1.0
 * Default W: 6
 * Default H: 4
 */

if (!defined('IN_GS')) { die('You cannot load this page directly.'); }

// Add $i18n_m for i18n lang files in Modules
$i18n_m = dash_module_i18n('itemsgroups');

$uid = 'itg_' . substr(md5(__FILE__), 0, 6);

$plugin_ok = function_exists('gsi_get_groups') && function_exists('gsi_db');
$groups    = [];
$counts    = [];

if ($plugin_ok) {
	$groups = gsi_get_groups();
	try {
		$db  = gsi_db();
		$res = $db->query("SELECT group_id, COUNT(*) as cnt FROM gsi_items GROUP BY group_id");
		while ($row = $res->fetchArray(SQLITE3_ASSOC)) { $counts[$row['group_id']] = (int)$row['cnt']; }
	} catch (\Throwable $e) {
		$counts = [];
	}
}

$layout_labels = [
	'full'  => $i18n_m('itg_lang_Layout_Full'),
	'half'  => $i18n_m('itg_lang_Layout_Half'),
	'third' => $i18n_m('itg_lang_Layout_Third'),
];
$layout_icons = [
	'full'  => '<svg viewBox="0 0 24 10" width="24" height="10"><rect x=".5" y=".5" width="23" height="9" rx="1.5" fill="none" stroke="currentColor" stroke-width="1"/><rect x="2" y="2" width="7" height="6" rx="1" fill="currentColor" opacity=".3"/><rect x="11" y="2" width="11" height="2.5" rx=".5" fill="currentColor" opacity=".5"/><rect x="11" y="5.5" width="8" height="2" rx=".5" fill="currentColor" opacity=".3"/></svg>',
	'half'  => '<svg viewBox="0 0 24 10" width="24" height="10"><rect x=".5" y=".5" width="10.5" height="9" rx="1.5" fill="none" stroke="currentColor" stroke-width="1"/><rect x="13" y=".5" width="10.5" height="9" rx="1.5" fill="none" stroke="currentColor" stroke-width="1"/><rect x="2" y="2" width="7.5" height="4" rx=".5" fill="currentColor" opacity=".3"/><rect x="14.5" y="2" width="7.5" height="4" rx=".5" fill="currentColor" opacity=".3"/></svg>',
	'third' => '<svg viewBox="0 0 24 10" width="24" height="10"><rect x=".5" y=".5" width="6.5" height="9" rx="1.5" fill="none" stroke="currentColor" stroke-width="1"/><rect x="8.75" y=".5" width="6.5" height="9" rx="1.5" fill="none" stroke="currentColor" stroke-width="1"/><rect x="17" y=".5" width="6.5" height="9" rx="1.5" fill="none" stroke="currentColor" stroke-width="1"/><rect x="2" y="2" width="3.5" height="4" rx=".5" fill="currentColor" opacity=".3"/><rect x="10.25" y="2" width="3.5" height="4" rx=".5" fill="currentColor" opacity=".3"/><rect x="18.5" y="2" width="3.5" height="4" rx=".5" fill="currentColor" opacity=".3"/></svg>',
];
?>

<style>
#<?php echo $uid ?> .itg-header {
	display: flex;
	align-items: center;
	justify-content: space-between;
	margin-bottom: 8px;
}
#<?php echo $uid ?> .itg-header h3 { margin: 0; }
#<?php echo $uid ?> .itg-btn-new {
	display: inline-block;
	background: #4a90d9;
	color: #fff;
	font-size: 12px;
	padding: 4px 10px;
	border-radius: 4px;
	text-decoration: none;
}
#<?php echo $uid ?> .itg-btn-new:hover { background: #357abd; }
#<?php echo $uid ?> .itg-table-wrap { max-height: 260px; overflow-y: auto; }
#<?php echo $uid ?> .itg-table {
	width: 100%;
	border-collapse: collapse;
	font-size: 12px;
}
#<?php echo $uid ?> .itg-table th {
	text-align: left;
	padding: 5px 8px;
	border-bottom: 2px solid #eee;
	color: #888;
	font-weight: 600;
	white-space: nowrap;
	position: sticky;
	top: 0;
	background: #fff;
}
#<?php echo $uid ?> .itg-table td {
	padding: 5px 8px;
	border-bottom: 1px solid #f3f3f3;
	vertical-align: middle;
}
#<?php echo $uid ?> .itg-table tr:last-child td { border-bottom: none; }
#<?php echo $uid ?> .itg-table tr:hover td { background: #fafafa; }
#<?php echo $uid ?> .itg-name {
	font-weight: 500;
	color: #333;
	max-width: 180px;
	overflow: hidden;
	text-overflow: ellipsis;
	white-space: nowrap;
}
#<?php echo $uid ?> .itg-count { color: #666; white-space: nowrap; }
#<?php echo $uid ?> .itg-layout {
	display: inline-flex;
	align-items: center;
	gap: 5px;
	color: #666;
	white-space: nowrap;
}
#<?php echo $uid ?> .itg-actions { white-space: nowrap; }
#<?php echo $uid ?> .itg-btn {
	display: inline-block;
	padding: 4px 6px;
	border-radius: 4px;
	font-size: 11px;
	text-decoration: none;
	border: 1px solid transparent;
}
#<?php echo $uid ?> .itg-btn-edit { background: #5EBD3E; color: #fff; }
#<?php echo $uid ?> .itg-btn-edit:hover { background: #4B9732; }
#<?php echo $uid ?> .itg-empty { color: #bbb; font-style: italic; text-align: center; padding: 16px; }
#<?php echo $uid ?> .itg-missing {
	color: #856404;
	background: #fff3cd;
	border: 1px solid #ffeeba;
	border-radius: 6px;
	padding: 10px 12px;
	font-size: 13px;
}
</style>

<div id="<?php echo $uid ?>">
	<div class="itg-header">
		<h3><svg xmlns="http://www.w3.org/2000/svg" style="vertical-align:middle;" width="24" height="24" viewBox="0 0 24 24"><path d="M0 0h24v24H0z" fill="none"/><path fill="currentColor" d="M8 3a3 3 0 0 1 3 3v1a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3zm0 9a3 3 0 0 1 3 3v3a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3v-3a3 3 0 0 1 3-3zm10-9a3 3 0 0 1 3 3v3a3 3 0 0 1-3 3h-2a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3zm0 11a3 3 0 0 1 3 3v1a3 3 0 0 1-3 3h-2a3 3 0 0 1-3-3v-1a3 3 0 0 1 3-3z"/></svg> <?php echo $i18n_m('itg_lang_Title'); ?></h3>
		<?php if ($plugin_ok): ?>
		<a class="itg-btn-new" href="load.php?id=gs_items&gsi_view=edit_group">+ <?php echo $i18n_m('itg_lang_New_Group'); ?></a>
		<?php endif ?>
	</div>

	<?php if (!$plugin_ok): ?>
		<p class="itg-missing">&#9888; <?php echo $i18n_m('itg_lang_plugin_not_active'); ?>.</p>
	<?php elseif (empty($groups)): ?>
		<p class="itg-empty"><?php echo $i18n_m('itg_lang_No_Groups'); ?>.</p>
	<?php else: ?>
	<div class="itg-table-wrap">
	<table class="itg-table">
		<tr>
			<th><?php echo $i18n_m('itg_lang_Name'); ?></th>
			<th><?php echo $i18n_m('itg_lang_Items'); ?></th>
			<th><?php echo $i18n_m('itg_lang_Layout'); ?></th>
			<th style="text-align:center;"><?php echo $i18n_m('itg_lang_Action'); ?></th>
		</tr>
		<?php foreach ($groups as $g):
			$name        = htmlspecialchars($g['name']);
			$item_count  = $counts[$g['id']] ?? 0;
			$layout_key  = $g['layout'] ?? 'half';
			$layout_lbl  = $layout_labels[$layout_key] ?? $layout_key;
			$layout_icon = $layout_icons[$layout_key] ?? '';
			$editUrl     = 'load.php?id=gs_items&gsi_view=edit_group&group_id=' . (int)$g['id'];
		?>
		<tr>
			<td class="itg-name" title="<?php echo $name; ?>"><?php echo $name; ?></td>
			<td class="itg-count"><?php echo $item_count; ?> <?php echo $item_count !== 1 ? $i18n_m('itg_lang_Items_Short') : $i18n_m('itg_lang_Item_Short'); ?></td>
			<td><span class="itg-layout"><?php echo $layout_icon; ?><?php echo $layout_lbl; ?></span></td>
			<td class="itg-actions" style="text-align:center;">
				<a class="itg-btn itg-btn-edit" href="<?php echo $editUrl; ?>" title="<?php echo $i18n_m('itg_lang_Edit'); ?>"><svg xmlns="http://www.w3.org/2000/svg" style="vertical-align:middle;" width="18" height="18" viewBox="0 0 16 16"><rect width="16" height="16" fill="none"/><path fill="#fff" d="M10.529 1.764a2.621 2.621 0 1 1 3.707 3.707l-.779.779L9.75 2.543zM9.043 3.25L2.657 9.636a2.96 2.96 0 0 0-.772 1.354l-.87 3.386a.5.5 0 0 0 .61.608l3.385-.869a2.95 2.95 0 0 0 1.354-.772l6.386-6.386z"/></svg></a>
			</td>
		</tr>
		<?php endforeach; ?>
	</table>
	</div>
	<?php endif; ?>
</div>
