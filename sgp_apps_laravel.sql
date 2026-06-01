INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES ('1', 'Admin SGP', 'admin@sgp.com', NULL, '$2y$12$Bq5nZjG9xk2FZLCD2/x75.GsjRkVGM7CA5a0sHWcJ9x/czum3ZZbO', NULL, '2026-05-20 09:21:39', '2026-05-20 09:21:39');

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES ('0ldnxLRe3AeuA37uvwgSAzaMeYawELN2LlTnC3fE', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Mobile Safari/537.36', 'eyJfdG9rZW4iOiJ6bEZUbTB5UG1nMjlhUmZQSGhuNXZvYkdnYjJtUldFVjR2R3psNUNBIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', '1779352312');

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('1', 'admin', 'web', '2026-05-20 09:21:38', '2026-05-20 09:21:38');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('2', 'mitra', 'web', '2026-05-20 09:21:38', '2026-05-20 09:21:38');

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES ('1', 'App\\\\Models\\\\User', '1');

INSERT INTO `products` (`id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `created_at`, `updated_at`) VALUES ('1', 'Buku Tulis Al-Khwarizmi', 'buku-tulis-al-khwarizmi', 'Buku tulis edisi Al-Khwarizmi. Menyajikan inspirasi tokoh ilmuwan Muslim yang ahli dalam matematika dan algoritma.', '50000', '120', '/images/BUKU1_clean.png', '2026-05-20 09:21:39', '2026-05-20 09:21:39');
INSERT INTO `products` (`id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `created_at`, `updated_at`) VALUES ('2', 'Buku Tulis Al-Jazari', 'buku-tulis-al-jazari', 'Buku tulis edisi Al-Jazari. Menginspirasi semangat belajar melalui tokoh perintis ilmu mekanik dan teknik mesin Islam.', '50000', '85', '/images/BUKU2_clean.png', '2026-05-20 09:21:39', '2026-05-20 09:21:39');
INSERT INTO `products` (`id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `created_at`, `updated_at`) VALUES ('3', 'Buku Tulis Ibnu Al-Haitham', 'buku-tulis-ibnu-al-haitham', 'Buku tulis edisi Ibnu Al-Haitham. Mengenalkan bapak optik modern yang mengagumkan melalui desain cover inspiratif.', '50000', '94', '/images/BUKU3_clean.png', '2026-05-20 09:21:39', '2026-05-20 09:21:39');

