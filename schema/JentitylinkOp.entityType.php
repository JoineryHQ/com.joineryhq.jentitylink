<?php
use CRM_Jentitylink_ExtensionUtil as E;

return [
  'name' => 'JentitylinkOp',
  'table' => 'civicrm_jentitylink_op',
  'class' => 'CRM_Jentitylink_DAO_JentitylinkOp',
  'getInfo' => fn() => [
    'title' => E::ts('Jentitylink Op'),
    'title_plural' => E::ts('Jentitylink Ops'),
    'description' => E::ts('Relevant op value for Entity Navigation Links'),
    'log' => TRUE,
  ],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique JentitylinkOp ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'jentitylink_id' => [
      'title' => E::ts('Jentitylink ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'EntityRef',
      'required' => TRUE,
      'description' => E::ts('FK to jentitylink'),
      'entity_reference' => [
        'entity' => 'Jentitylink',
        'key' => 'id',
        'on_delete' => 'CASCADE',
      ],
    ],
    'op' => [
      'title' => E::ts('Op'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'description' => E::ts('e.g. view.contact.activity'),
    ],
  ],
];
