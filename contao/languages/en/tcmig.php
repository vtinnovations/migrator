<?php

/*
 * Contao Migrator
 *
 * Package: vtinnovations/migrator
 * Copyright: V&T Innovations Team
 * Licence: LGPL-3.0-or-later
 * Website: https://www.v-t.one
 */

declare(strict_types=1);

/*
 * English UI strings for the Contao Migrator. Single source of truth: the back end module,
 * the licence panel, the licence actions and the standalone recovery panel all read from here, so
 * no user-facing text is hardcoded in a class.
 */

$GLOBALS['TL_LANG']['tcmig']['sub']                     = 'Move a Contao&nbsp;5 site to a new host — download a portable package, import one, or push it directly server&#8209;to&#8209;server.';
$GLOBALS['TL_LANG']['tcmig']['tab_export']              = 'Export';
$GLOBALS['TL_LANG']['tcmig']['tab_import']              = 'Import';
$GLOBALS['TL_LANG']['tcmig']['tab_s2s']                 = 'Server&#8209;to&#8209;server';
$GLOBALS['TL_LANG']['tcmig']['tab_recovery']            = 'Recovery panel';
$GLOBALS['TL_LANG']['tcmig']['license_locked']          = 'This plugin requires a licence. Activate it under Contao → Settings to unlock every feature.';
$GLOBALS['TL_LANG']['tcmig']['license_h']               = 'Licence required';
$GLOBALS['TL_LANG']['tcmig']['license_d']               = 'The migrator is licensed per domain via v-t.one. Open Contao → Settings and activate your licence key there.';
$GLOBALS['TL_LANG']['tcmig']['license_key_label']       = 'License key';
$GLOBALS['TL_LANG']['tcmig']['license_btn']             = 'Open Settings';
$GLOBALS['TL_LANG']['tcmig']['license_invalid']         = 'That license key is not valid. The plugin stays locked.';
$GLOBALS['TL_LANG']['tcmig']['recovery_h']              = 'Standalone recovery panel';
$GLOBALS['TL_LANG']['tcmig']['recovery_d']              = 'A web-root file that drives a migration and runs <code>contao:migrate</code> independently of the backend — use it if the backend breaks after a cross-version restore.';
$GLOBALS['TL_LANG']['tcmig']['recovery_link']           = 'Open standalone recovery panel&nbsp;&rarr;';
$GLOBALS['TL_LANG']['tcmig']['recovery_note']           = ' A web-root file that drives a migration and runs <code>contao:migrate</code> independently of the backend — use it if the backend breaks after a cross-version restore.';
$GLOBALS['TL_LANG']['tcmig']['recovery_token']          = 'Recovery token';
$GLOBALS['TL_LANG']['tcmig']['recovery_token_loc']      = '(also at <code>var/migrator/auth.token</code>, needed when the backend is down)';
$GLOBALS['TL_LANG']['tcmig']['export_h']                = 'Export';
$GLOBALS['TL_LANG']['tcmig']['export_d']                = 'Build a portable <code>.tcmig</code> package of this site and download it.';
$GLOBALS['TL_LANG']['tcmig']['export_pass']             = 'Export passphrase';
$GLOBALS['TL_LANG']['tcmig']['export_pass_hint']        = '(optional — encrypts secrets &amp; signs the package)';
$GLOBALS['TL_LANG']['tcmig']['export_btn']              = 'Start export';
$GLOBALS['TL_LANG']['tcmig']['import_h']                = 'Import';
$GLOBALS['TL_LANG']['tcmig']['import_d']                = 'Upload a <code>.tcmig</code> package and restore it onto this site.';
$GLOBALS['TL_LANG']['tcmig']['import_file']             = 'Package file';
$GLOBALS['TL_LANG']['tcmig']['import_file_hint']        = '(single .tcmig)';
$GLOBALS['TL_LANG']['tcmig']['pass']                    = 'Passphrase';
$GLOBALS['TL_LANG']['tcmig']['pass_hint_signed']        = '(if the package was passphrase-signed)';
$GLOBALS['TL_LANG']['tcmig']['import_btn']              = 'Upload &amp; import';
$GLOBALS['TL_LANG']['tcmig']['split_q']                 = 'Package too large for a single upload? Split the download below into small parts, then select them all here — they upload one after another.';
$GLOBALS['TL_LANG']['tcmig']['split_size_label']        = 'Max MB per part';
$GLOBALS['TL_LANG']['tcmig']['split_prepare_btn']       = 'Prepare parts';
$GLOBALS['TL_LANG']['tcmig']['split_parts_label']       = 'Select all parts at once (.001, .002, …)';
$GLOBALS['TL_LANG']['tcmig']['split_upload_btn']        = 'Upload &amp; import';
$GLOBALS['TL_LANG']['tcmig']['js_no_files']             = 'No files selected.';
$GLOBALS['TL_LANG']['tcmig']['js_uploading']            = 'Uploading part';
$GLOBALS['TL_LANG']['tcmig']['js_upload_err']           = 'Error on part';
$GLOBALS['TL_LANG']['tcmig']['js_upload_fail']          = 'Upload failed (network/timeout) — reload and retry.';
$GLOBALS['TL_LANG']['tcmig']['js_assembling']           = 'Assembling parts & starting import…';
$GLOBALS['TL_LANG']['tcmig']['js_assemble_err']         = 'Assemble error:';
$GLOBALS['TL_LANG']['tcmig']['js_assemble_fail']        = 'Assemble failed (network/timeout).';
$GLOBALS['TL_LANG']['tcmig']['js_fits_one']             = 'Package fits one file — use Download above.';
$GLOBALS['TL_LANG']['tcmig']['js_parts']                = 'parts of ~';
$GLOBALS['TL_LANG']['tcmig']['js_total']                = 'total';
$GLOBALS['TL_LANG']['tcmig']['js_part']                 = 'part';
$GLOBALS['TL_LANG']['tcmig']['js_dl_all']               = 'Download all sequentially';
$GLOBALS['TL_LANG']['tcmig']['split_start_btn']         = 'Start split import';
$GLOBALS['TL_LANG']['tcmig']['split_session']           = 'Split import session %s — %d part(s) uploaded. Upload the volumes in order (.001, .002, …); the next expected is part %s.';
$GLOBALS['TL_LANG']['tcmig']['next_part']               = 'Next part file';
$GLOBALS['TL_LANG']['tcmig']['upload_part_btn']         = 'Upload part %s';
$GLOBALS['TL_LANG']['tcmig']['assemble_btn']            = 'Assemble %d part(s) &amp; import';
$GLOBALS['TL_LANG']['tcmig']['s2s_intro']               = '<strong>Direct server-to-server transfer</strong> — no manual download/upload. One install is the <strong>DESTINATION</strong> (the new host, receives), the other the <strong>SOURCE</strong> (the old host, sends). Run the migrator backend on BOTH.<ol style="margin:10px 0 4px;padding-left:22px;line-height:1.7"><li><strong>On the DESTINATION</strong> (this backend on the new host) — card &ldquo;Receive&rdquo; below: click &ldquo;Mint pairing token&rdquo;. It is a single-use token, valid only for this one transfer and only for a short time.</li><li><strong>Copy</strong> the token and take it to the SOURCE.</li><li><strong>On the SOURCE</strong> (the old host&rsquo;s migrator backend) — card &ldquo;Send&rdquo;: paste the destination&rsquo;s base URL and the token, set a passphrase, then &ldquo;Build &amp; push&rdquo;.</li><li>The source builds the package and pushes it HMAC-signed straight to the destination, which starts the import automatically.</li></ol><strong>Important:</strong> the package must be <strong>passphrase-signed</strong> — you need the SAME passphrase on the destination to verify it, so note it down.';
$GLOBALS['TL_LANG']['tcmig']['recv_h']                  = 'Receive';
$GLOBALS['TL_LANG']['tcmig']['recv_mode']               = '(Mode B — DESTINATION)';
$GLOBALS['TL_LANG']['tcmig']['recv_d']                  = 'On the NEW host: mint the single-use token here, then hand it to the source.';
$GLOBALS['TL_LANG']['tcmig']['mint_btn']                = 'Mint pairing token';
$GLOBALS['TL_LANG']['tcmig']['send_h']                  = 'Send';
$GLOBALS['TL_LANG']['tcmig']['send_mode']               = '(Mode B — SOURCE)';
$GLOBALS['TL_LANG']['tcmig']['send_d']                  = 'On the OLD host: build the package and push it straight to the paired destination.';
$GLOBALS['TL_LANG']['tcmig']['dest_url']                = 'Destination base URL';
$GLOBALS['TL_LANG']['tcmig']['pairing']                 = 'Pairing token';
$GLOBALS['TL_LANG']['tcmig']['send_pass_hint']          = '(required so the destination can verify the package)';
$GLOBALS['TL_LANG']['tcmig']['push_btn']                = 'Build &amp; push';
$GLOBALS['TL_LANG']['tcmig']['job']                     = 'Job';
$GLOBALS['TL_LANG']['tcmig']['download_pkg']            = 'Download package';
$GLOBALS['TL_LANG']['tcmig']['paused_pass_msg']         = 'This package is passphrase-signed. Enter the export passphrase to verify and continue.';
$GLOBALS['TL_LANG']['tcmig']['paused_pass_btn']         = 'Verify &amp; continue';
$GLOBALS['TL_LANG']['tcmig']['compat_warn']             = 'Compatibility warnings:';
$GLOBALS['TL_LANG']['tcmig']['compat_btn']              = 'Proceed anyway';
$GLOBALS['TL_LANG']['tcmig']['composer_warn']           = 'composer.json issues that may break install on the destination — review before sending:';
$GLOBALS['TL_LANG']['tcmig']['composer_btn']            = 'Proceed anyway';
$GLOBALS['TL_LANG']['tcmig']['composer_fix_btn']        = 'Fix it for the migration package (ship vendor/ + portable composer.json)';
$GLOBALS['TL_LANG']['tcmig']['cw_missing']              = 'composer.json not found in the project root — the package cannot be audited before sending.';
$GLOBALS['TL_LANG']['tcmig']['cw_invalid_json']         = 'composer.json is not valid JSON — fix it before migrating.';
$GLOBALS['TL_LANG']['tcmig']['cw_repo_path']            = 'Repository "%s" is a local PATH repo (%s) — the destination host will not have this directory, so composer install fails unless the package is published or the same path exists there.';
$GLOBALS['TL_LANG']['tcmig']['cw_repo_vcs']             = 'Repository "%s" is a %s repo (%s) — the destination needs network access and credentials to reach it during composer install.';
$GLOBALS['TL_LANG']['tcmig']['cw_repo_custom']          = 'Custom composer repository "%s" (%s) — make sure it is reachable and authenticated on the destination host.';
$GLOBALS['TL_LANG']['tcmig']['cw_packagist_disabled']   = 'Packagist is disabled in composer.json — every dependency must come from the custom repositories, which have to be reachable on the destination host.';
$GLOBALS['TL_LANG']['tcmig']['cw_dev_constraint']       = 'Package "%s" is required at a dev constraint ("%s") — dev versions are not reproducible unless their source repo is reachable on the destination.';
$GLOBALS['TL_LANG']['tcmig']['cw_min_stability']        = 'minimum-stability is "%s" (not stable) — the destination may resolve different, unstable versions than the source.';
$GLOBALS['TL_LANG']['tcmig']['cw_path_no_version']      = 'Path package "%s" (%s) has no "version" in its composer.json — composer install may refuse it on the destination (path packages should pin a version).';
$GLOBALS['TL_LANG']['tcmig']['urlmap_msg']              = 'Confirm the host rewrite before the database is rewritten:';
$GLOBALS['TL_LANG']['tcmig']['urlmap_old']              = 'Old host';
$GLOBALS['TL_LANG']['tcmig']['urlmap_new']              = 'New host';
$GLOBALS['TL_LANG']['tcmig']['urlmap_btn']              = 'Apply rewrite';
$GLOBALS['TL_LANG']['tcmig']['jobs_h']                  = 'Jobs';
$GLOBALS['TL_LANG']['tcmig']['no_jobs']                 = 'No jobs yet.';
$GLOBALS['TL_LANG']['tcmig']['col_id']                  = 'ID';
$GLOBALS['TL_LANG']['tcmig']['col_type']                = 'Type';
$GLOBALS['TL_LANG']['tcmig']['col_state']               = 'State';
$GLOBALS['TL_LANG']['tcmig']['col_progress']            = 'Progress';
$GLOBALS['TL_LANG']['tcmig']['col_action']              = 'Action';
$GLOBALS['TL_LANG']['tcmig']['cancel_btn']              = 'Cancel';
$GLOBALS['TL_LANG']['tcmig']['cancel_confirm']          = 'Cancel this job?';
$GLOBALS['TL_LANG']['tcmig']['delete_btn']              = 'Delete';
$GLOBALS['TL_LANG']['tcmig']['delete_confirm']          = 'Delete this job and its package/backup? This cannot be undone.';
$GLOBALS['TL_LANG']['tcmig']['dl']                      = 'download';
$GLOBALS['TL_LANG']['tcmig']['split_parts']             = 'split parts';
$GLOBALS['TL_LANG']['tcmig']['mint_text']               = 'Pairing token (valid until %s UTC) — paste this into the SOURCE install. It is shown only once:';
$GLOBALS['TL_LANG']['tcmig']['err_no_package']          = 'No valid package uploaded.';
$GLOBALS['TL_LANG']['tcmig']['err_invalid_isess']       = 'Invalid import session.';
$GLOBALS['TL_LANG']['tcmig']['err_no_part']             = 'No valid part uploaded.';
$GLOBALS['TL_LANG']['tcmig']['err_no_parts']            = 'No parts uploaded yet.';
$GLOBALS['TL_LANG']['tcmig']['err_unknown_job']         = 'Unknown job %s.';
$GLOBALS['TL_LANG']['tcmig']['panel_key_label']           = 'Licence key';
$GLOBALS['TL_LANG']['tcmig']['panel_key_placeholder']     = 'XXXXX-XXXXX-XXXXX-XXXXX';
$GLOBALS['TL_LANG']['tcmig']['panel_activate']            = 'Verify & activate licence';
$GLOBALS['TL_LANG']['tcmig']['panel_refresh']             = 'Update licence';
$GLOBALS['TL_LANG']['tcmig']['panel_remove']              = 'Remove licence';
$GLOBALS['TL_LANG']['tcmig']['panel_remove_confirm']      = 'Remove the licence and disable the migrator on this instance?';
$GLOBALS['TL_LANG']['tcmig']['panel_status_unlicensed']   = 'Not licensed';
$GLOBALS['TL_LANG']['tcmig']['panel_status_trial']        = 'Trial licence active';
$GLOBALS['TL_LANG']['tcmig']['panel_status_free']         = 'Free licence active';
$GLOBALS['TL_LANG']['tcmig']['panel_status_pro']          = 'Pro licence active';
$GLOBALS['TL_LANG']['tcmig']['panel_status_pro_fallback'] = 'Pro licence expired — Free feature set active';
$GLOBALS['TL_LANG']['tcmig']['panel_status_expired']      = 'Licence expired';
$GLOBALS['TL_LANG']['tcmig']['panel_status_invalid']      = 'Licence cannot be verified on this installation';
$GLOBALS['TL_LANG']['tcmig']['panel_key']                 = 'Key';
$GLOBALS['TL_LANG']['tcmig']['panel_package']             = 'Package';
$GLOBALS['TL_LANG']['tcmig']['panel_pkg_free']            = 'Free';
$GLOBALS['TL_LANG']['tcmig']['panel_pkg_pro']             = 'Pro';
$GLOBALS['TL_LANG']['tcmig']['panel_pkg_demo']            = 'Demo';
$GLOBALS['TL_LANG']['tcmig']['panel_valid_from']          = 'Valid from';
$GLOBALS['TL_LANG']['tcmig']['panel_valid_until']         = 'Valid until';
$GLOBALS['TL_LANG']['tcmig']['panel_last_verified']       = 'Last verified';
$GLOBALS['TL_LANG']['tcmig']['panel_lifetime']            = 'unlimited';
$GLOBALS['TL_LANG']['tcmig']['panel_configured_hosts']    = 'Configured hosts';
$GLOBALS['TL_LANG']['tcmig']['panel_hint']                = 'Enter your V-T.ONE licence key below and save to unlock the migrator on this instance.';
$GLOBALS['TL_LANG']['tcmig']['panel_unavailable']         = 'Licence panel unavailable.';
$GLOBALS['TL_LANG']['tcmig']['flash_activated']           = 'Licence activated.';
$GLOBALS['TL_LANG']['tcmig']['flash_not_activated']       = 'The licence could not be activated for this instance.';
$GLOBALS['TL_LANG']['tcmig']['flash_activate_failed']     = 'The licence could not be activated.';
$GLOBALS['TL_LANG']['tcmig']['flash_updated']             = 'Licence updated.';
$GLOBALS['TL_LANG']['tcmig']['flash_update_failed']       = 'The licence could not be updated.';
$GLOBALS['TL_LANG']['tcmig']['flash_removed']             = 'Licence removed.';
$GLOBALS['TL_LANG']['tcmig']['flash_remove_failed']       = 'The licence could not be removed.';
$GLOBALS['TL_LANG']['tcmig']['err_no_domain']           = 'No configured domain on this instance — set the root page domain first.';
$GLOBALS['TL_LANG']['tcmig']['err_empty_key']           = 'Enter a licence key.';
$GLOBALS['TL_LANG']['tcmig']['err_no_state']            = 'No licence is stored to update.';
$GLOBALS['TL_LANG']['tcmig']['err_generic']             = 'The licence request could not be completed.';

/*
 * Feature tiers. Export, import and the recovery panel are the Free feature set; direct
 * server-to-server transfer is the paid capability. These strings name that boundary wherever an
 * operator meets it: the Settings status block, the locked Server-to-server panel, the refusal a
 * hand-built POST gets back, and the recovery panel.
 */
$GLOBALS['TL_LANG']['tcmig']['panel_capabilities']      = 'Included';
$GLOBALS['TL_LANG']['tcmig']['cap_archive']             = 'Export, import & recovery';
$GLOBALS['TL_LANG']['tcmig']['cap_direct']              = 'Server-to-server transfer';
$GLOBALS['TL_LANG']['tcmig']['tier_locked']             = 'Server-to-server transfer is not included in this licence. Export, import and recovery stay available.';
$GLOBALS['TL_LANG']['tcmig']['s2s_tier_h']              = 'Not included in this licence';
$GLOBALS['TL_LANG']['tcmig']['s2s_tier_d']              = 'Direct server-to-server transfer needs a Pro licence. Export a .tcmig package and import it on the destination instead — that path is included in every licence. Both the sending and the receiving installation need the Pro capability for a direct transfer.';
$GLOBALS['TL_LANG']['tcmig']['rec_tier']                = 'This licence covers export, import and recovery. “Mint pairing token” needs a Pro licence and stays disabled.';

$GLOBALS['TL_LANG']['tcmig']['rec_title']               = 'Contao Migrator — Recovery';
$GLOBALS['TL_LANG']['tcmig']['rec_login_h']             = 'Contao Migrator — Recovery';
$GLOBALS['TL_LANG']['tcmig']['rec_token_label']         = 'Operator token';
$GLOBALS['TL_LANG']['tcmig']['rec_open']                = 'Open recovery panel';
$GLOBALS['TL_LANG']['tcmig']['rec_no_token']            = 'No operator token exists yet. Start an export or import once in the back end so the token file is created, then come back here.';
$GLOBALS['TL_LANG']['tcmig']['rec_wrong_token']         = 'Wrong token.';
$GLOBALS['TL_LANG']['tcmig']['rec_locked']              = 'This plugin is locked. Activate a valid licence under Contao → Settings, legend “V-T.ONE Licence management”, section “Migrator”, to unlock the recovery actions. Status stays readable, but every action is disabled.';
$GLOBALS['TL_LANG']['tcmig']['rec_drive']               = 'Drive active job';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate']             = 'Run contao:migrate';
$GLOBALS['TL_LANG']['tcmig']['rec_mint']                = 'Mint pairing token';
$GLOBALS['TL_LANG']['tcmig']['rec_cancel']              = 'Cancel job';

$GLOBALS['TL_LANG']['tcmig']['rec_login_title']         = 'Migrator recovery — login';
$GLOBALS['TL_LANG']['tcmig']['rec_panel_title']         = 'Migrator recovery';
$GLOBALS['TL_LANG']['tcmig']['rec_panel_h']             = 'Contao Migrator — recovery panel';
$GLOBALS['TL_LANG']['tcmig']['rec_loading']             = 'Loading…';
$GLOBALS['TL_LANG']['tcmig']['rec_no_job']              = 'No migration job found.';
$GLOBALS['TL_LANG']['tcmig']['rec_no_active_job']       = 'No active job.';
$GLOBALS['TL_LANG']['tcmig']['rec_no_active_drive']     = 'No active job to drive.';
$GLOBALS['TL_LANG']['tcmig']['rec_restart_failed']      = 'Job could not be restarted.';
$GLOBALS['TL_LANG']['tcmig']['rec_need_pass']           = ' — passphrase required';
$GLOBALS['TL_LANG']['tcmig']['rec_pass_signed']         = 'This package is passphrase-signed.';
$GLOBALS['TL_LANG']['tcmig']['rec_pass_prompt']         = 'Enter the export passphrase to verify it and continue:';
$GLOBALS['TL_LANG']['tcmig']['rec_pass_placeholder']    = 'Export passphrase';
$GLOBALS['TL_LANG']['tcmig']['rec_pass_submit']         = 'Verify & continue';
$GLOBALS['TL_LANG']['tcmig']['rec_verifying']           = 'Verifying…';
$GLOBALS['TL_LANG']['tcmig']['rec_pass_error']          = 'Passphrase error: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_pass_req_failed']     = 'Passphrase request failed.';
$GLOBALS['TL_LANG']['tcmig']['rec_driving']             = 'Driving…';
$GLOBALS['TL_LANG']['tcmig']['rec_tick_error']          = 'Tick error: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_migrating']           = 'Migrating…';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate_running']     = 'Running contao:migrate…';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate_nojson']      = 'Migrate failed — HTTP %s (no JSON). See the log.';
$GLOBALS['TL_LANG']['tcmig']['rec_empty_response']      = '(empty response — most likely a PHP timeout or memory limit)';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate_error']       = 'Migrate error: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate_done']        = 'contao:migrate finished (exit %s). Reload the back end.';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate_failed']      = 'contao:migrate failed (migrate exit %s, assets exit %s).';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate_req_failed']  = 'Migrate request failed (network/abort): %s';
$GLOBALS['TL_LANG']['tcmig']['rec_unknown']             = 'unknown';
$GLOBALS['TL_LANG']['tcmig']['rec_minting']             = 'Minting…';
$GLOBALS['TL_LANG']['tcmig']['rec_mint_error']          = 'Mint error: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_mint_head']           = 'Pairing token (single use, valid until %s):';
$GLOBALS['TL_LANG']['tcmig']['rec_mint_note']           = 'Paste it into the push form on the SOURCE installation. Shown once — copy it now.';
$GLOBALS['TL_LANG']['tcmig']['rec_mint_req_failed']     = 'Mint request failed.';
$GLOBALS['TL_LANG']['tcmig']['rec_cw_head']             = 'composer.json warnings before sending:';
$GLOBALS['TL_LANG']['tcmig']['rec_cw_fix']              = 'Fix it for the package';
$GLOBALS['TL_LANG']['tcmig']['rec_cw_continue']         = 'Continue anyway';
$GLOBALS['TL_LANG']['tcmig']['rec_confirm_error']       = 'Confirmation error: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_confirm_req_failed']  = 'Confirmation request failed.';
$GLOBALS['TL_LANG']['tcmig']['rec_fix_error']           = 'Fix error: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_fix_req_failed']      = 'Fix request failed.';
$GLOBALS['TL_LANG']['tcmig']['rec_cancel_confirm']      = 'Cancel this job?';
$GLOBALS['TL_LANG']['tcmig']['rec_cancel_error']        = 'Cancel error: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_cancel_req_failed']   = 'Cancel request failed.';
$GLOBALS['TL_LANG']['tcmig']['rec_hint']                = '“Drive” advances a paused/running migration. “Run contao:migrate” repairs the database schema (creating tables a newer Contao expects after a cross-version restore) AND re-publishes the bundle web assets (recreating public/bundles/ — fixes an unstyled back end/front end after a fresh restore). “Mint pairing token” creates a one-time token for mode B (this installation is the DESTINATION) — paste it into the source installation. Everything runs server-side in-process — no shell needed.';
