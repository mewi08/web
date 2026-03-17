drop database if exists tracking;
create database tracking;
use tracking;

CREATE TABLE users (
    moodle_id         INT UNSIGNED NOT NULL,
    document_type     VARCHAR(50)  NULL,
    document_number   VARCHAR(12)  NULL,
    name              VARCHAR(50)  NOT NULL,
    last_name         VARCHAR(50)  NOT NULL,
    company_rol       VARCHAR(50)  NULL,
    email             VARCHAR(50)  NULL,
    phone             CHAR(9)      NULL,
    profile_completed BOOLEAN      NOT NULL DEFAULT FALSE,
    is_active         BOOLEAN      NOT NULL DEFAULT TRUE,
    created_at        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME     NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (moodle_id),
    UNIQUE KEY unique_document (document_type, document_number),
    UNIQUE KEY unique_phone (phone)
) ENGINE=InnoDB;

create table video(
    id                  int unsigned auto_increment primary key,
    title               varchar(50) not null,
    description         text not null,
    duration_seconds    int unsigned not null,
    video_url           varchar(255) not null,
    is_active           boolean not null default true,
    created_at          datetime not null default current_timestamp,
    updated_at          datetime null on update current_timestamp
)ENGINE = InnoDB;

CREATE TABLE video_tracking (
    id             	INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id         INT(10) UNSIGNED NOT NULL,
    course_id       INT(10) UNSIGNED NOT NULL,
    course_name     VARCHAR(100) NULL,
    video_id        INT(10) UNSIGNED NOT NULL,
    watched_seconds INT(10) UNSIGNED NOT NULL DEFAULT 0,
    percentage      DECIMAL(5,2)     NOT NULL DEFAULT 0.00,
    status         	ENUM('not started', 'in progress', 'completed') NOT NULL DEFAULT 'not started',
    started_at      DATETIME         NULL DEFAULT NULL,
    completed_at    DATETIME         NULL DEFAULT NULL,
    last_activity   DATETIME         NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at     DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    foreign key (video_id) references video(id),
    Foreign Key (user_id) REFERENCES users(moodle_id),
    UNIQUE KEY unique_user_video (user_id, course_id, video_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;