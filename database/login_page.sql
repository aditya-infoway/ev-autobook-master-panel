CREATE TABLE IF NOT EXISTS login_page_settings (
    slot VARCHAR(32) NOT NULL,
    part SMALLINT UNSIGNED NOT NULL,
    payload MEDIUMBLOB NOT NULL,
    PRIMARY KEY (slot, part)
) ENGINE=InnoDB;
