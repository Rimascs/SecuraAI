-- Select the intended existing database before importing.
CREATE TABLE IF NOT EXISTS password_recovery (
    user_id INT NOT NULL PRIMARY KEY,
    token_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    expires_at DATETIME NOT NULL,
    CONSTRAINT fk_password_recovery_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
