-- PLACEHOLDER stock values for the Find a Distributor category / stocking filters.
-- Demo data only. Not real distributor information. Run on the local site, never on live.
-- Assumes the table prefix is wp_. Safe to re-run: it clears then rewrites the two fields.
--
-- Rule, by post ID modulo 6 (sleep_status / goliath_status):
--   0  stocking      / stocking
--   1  stocking      / (not set)
--   2  (not set)     / stocking
--   3  stocking      / non_stocking
--   4  non_stocking  / stocking
--   5  (not set)     / (not set)

DELETE FROM wp_postmeta
WHERE meta_key IN ('sleep_status', '_sleep_status', 'goliath_status', '_goliath_status')
  AND post_id IN (SELECT ID FROM wp_posts WHERE post_type = 'distributor_location');

INSERT INTO wp_postmeta (post_id, meta_key, meta_value)
SELECT ID, 'sleep_status',
  CASE ID % 6 WHEN 0 THEN 'stocking' WHEN 1 THEN 'stocking' WHEN 3 THEN 'stocking' WHEN 4 THEN 'non_stocking' ELSE '' END
FROM wp_posts WHERE post_type = 'distributor_location';

INSERT INTO wp_postmeta (post_id, meta_key, meta_value)
SELECT ID, '_sleep_status', 'field_kogler_location_sleep_status'
FROM wp_posts WHERE post_type = 'distributor_location';

INSERT INTO wp_postmeta (post_id, meta_key, meta_value)
SELECT ID, 'goliath_status',
  CASE ID % 6 WHEN 0 THEN 'stocking' WHEN 2 THEN 'stocking' WHEN 3 THEN 'non_stocking' WHEN 4 THEN 'stocking' ELSE '' END
FROM wp_posts WHERE post_type = 'distributor_location';

INSERT INTO wp_postmeta (post_id, meta_key, meta_value)
SELECT ID, '_goliath_status', 'field_kogler_location_goliath_status'
FROM wp_posts WHERE post_type = 'distributor_location';

-- To remove the placeholders again, run only the DELETE above.
