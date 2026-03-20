<?php
use CRM_Jentitylink_ExtensionUtil as E;

return [
  'name' => 'Jentitylink',
  'table' => 'civicrm_jentitylink',
  'class' => 'CRM_Jentitylink_DAO_Jentitylink',
  'getInfo' => fn() => [
    'title' => E::ts('Jentitylink'),
    'title_plural' => E::ts('Jentitylinks'),
    'description' => E::ts('Links configured by Entity Navigation Links extension'),
    'log' => TRUE,
    'label_field' => 'title',
  ],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique Jentitylink ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'entity_name' => [
      'title' => E::ts('Entity Name'),
      'sql_type' => 'varchar(64)',
      'input_type' => 'Text',
      'description' => E::ts('e.g. "Contact"'),
    ],
    'entity_type' => [
      'title' => E::ts('Entity Type'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'description' => E::ts('e.g. "Individual"; stores packed arrays delimited with CRM_Core_DAO::VALUE_SEPARATOR'),
    ],
    'permission' => [
      'title' => E::ts('Permission'),
      'sql_type' => 'varchar(128)',
      'input_type' => 'Text',
      'description' => E::ts('require this permisison to display the link'),
    ],
    'name' => [
      'title' => E::ts('Name'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'description' => E::ts('user-visible link text'),
    ],
    'title' => [
      'title' => E::ts('Title'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'description' => E::ts('link title attribute'),
    ],
    'url' => [
      'title' => E::ts('Url'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'description' => E::ts('link url'),
    ],
    'class' => [
      'title' => E::ts('Class'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'description' => E::ts('link class attribute'),
    ],
    'weight' => [
      'title' => E::ts('Weight'),
      'sql_type' => 'int',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('link weight/order'),
      'default' => 0,
    ],
    'is_active' => [
      'title' => E::ts('Enabled'),
      'sql_type' => 'boolean',
      'input_type' => 'CheckBox',
      'required' => TRUE,
      'description' => E::ts('is this link active'),
      'default' => TRUE,
    ],
  ],
];
