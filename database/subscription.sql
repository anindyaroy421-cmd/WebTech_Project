-- Run once, after minishop.sql
USE minishop_db;
ALTER TABLE newsletter_subscribers
  ADD COLUMN preference ENUM('All','Shirt','T-Shirt') NOT NULL DEFAULT 'All';
