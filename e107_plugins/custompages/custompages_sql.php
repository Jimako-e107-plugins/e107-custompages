CREATE TABLE custompages (
  cp_id int(10) unsigned NOT NULL auto_increment,
  cp_title varchar(255) NOT NULL default '',
  cp_template varchar(50) NOT NULL default '',
  cp_fields text,
  PRIMARY KEY  (cp_id),
  UNIQUE KEY cp_template (cp_template)
) ENGINE=InnoDB;

CREATE TABLE custompages_value (
  cpv_page int(10) unsigned NOT NULL default '0',
  cpv_fields text,
  PRIMARY KEY  (cpv_page)
) ENGINE=InnoDB;
