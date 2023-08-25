<#1>
<?php
/** @var $ilDB ilDBInterface */
$table_name = 'srdashboard_config';
$columns = [
    'identifier' => [
        'notnull' => '1',
        'length'  => '254',
        'type'    => 'text',
    ],
    'configuration' => [
        'notnull' => '1',
        'length'  => '4000',
        'type'    => 'text',
    ],
];

if (!$ilDB->tableExists($table_name)) {
    $ilDB->createTable($table_name, $columns);
    $ilDB->addPrimaryKey($table_name, [
        'identifier',
    ]);
}
?>
<#2>
<?php
/** @var $ilDB ilDBInterface */
$table_name = 'srdashboard_config';
if ($ilDB->tableExists($table_name)) {
    $ilDB->insert($table_name, [
        'identifier'    => ['text', 'title'],
        'configuration' => ['text', ''],
    ]);

    $ilDB->insert($table_name, [
        'identifier'    => ['text', 'metadata_set'],
        'configuration' => ['text', ''],
    ]);

    $ilDB->insert($table_name, [
        'identifier'    => ['text', 'default_filter'],
        'configuration' => ['text', ''],
    ]);

    $ilDB->insert($table_name, [
        'identifier'    => ['text', 'visible_obj_types'],
        'configuration' => ['text', ''],
    ]);
}
?>
<#3>
<?php
/** @var $ilDB ilDBInterface */
$table_name = 'srdashboard_config';
if ($ilDB->tableExists($table_name)) {
    $ilDB->insert($table_name, [
        'identifier'    => ['text', 'uncategorised_label'],
        'configuration' => ['text', ''],
    ]);
}
?>
<#4>
<?php
/** @var $ilDB ilDBInterface */
$table_name = 'srdashboard_config';
if ($ilDB->tableExists($table_name)) {
    $ilDB->insert($table_name, [
        'identifier'    => ['text', 'filter_case_sensitive'],
        'configuration' => ['text', ''],
    ]);
}
?>
<#5>
<?php
/** @var $ilDB ilDBInterface */
$table_name = 'srdashboard_config';
if ($ilDB->tableExists($table_name)) {
    $ilDB->insert($table_name, [
        'identifier'    => ['text', 'store_active_filter_in_session'],
        'configuration' => ['text', ''],
    ]);
}
?>
<#6>
<?php
/** @var $ilDB ilDBInterface */
$table_name = 'srdashboard_config';
if ($ilDB->tableExists($table_name)) {
    $ilDB->insert($table_name, [
        'identifier'    => ['text', 'show_favorites_mode'],
        'configuration' => ['text', ''],
    ]);
}
?>
