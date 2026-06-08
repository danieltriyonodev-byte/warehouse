SET @hash = '$2y$10$Le4yQcXwtVyDSUYoji/D7uqGzMjKly/TMDp4wf7LyXiTRZgPDRQya';

UPDATE app_users
SET password_hash = @hash, status = 'active', updated_at = NOW()
WHERE username = 'admin';

INSERT IGNORE INTO warehouse_customers
    (customer_code, customer_name, contact_person, phone, email, address, status, notes, created_by, created_at)
VALUES
    ('DUMMY-ACME', 'PT Acme Mining Services', 'Rina Customer', '0811000001', 'owner.acme@example.test', 'Dummy customer untuk uji warehouse antar perusahaan', 'active', 'Dummy data testing', 1, NOW()),
    ('DUMMY-BETA', 'PT Beta Energy Parts', 'Budi Customer', '0811000002', 'owner.beta@example.test', 'Dummy customer kedua', 'active', 'Dummy data testing', 1, NOW());

INSERT IGNORE INTO item_categories
    (category_code, category_name, description, status, created_at)
VALUES
    ('DUMMY-SAFETY', 'Safety Equipment', 'Dummy kategori safety', 'active', NOW()),
    ('DUMMY-ELECT', 'Electrical Tools', 'Dummy kategori electrical', 'active', NOW());

INSERT IGNORE INTO item_units
    (unit_code, unit_name, status, created_at)
VALUES
    ('DUM-PCS', 'Pieces', 'active', NOW()),
    ('DUM-UNT', 'Unit', 'active', NOW());

INSERT IGNORE INTO warehouse_locations
    (location_code, location_name, description, status, created_at)
VALUES
    ('DUMMY-A1', 'Gudang Dummy A1', 'Rak dummy untuk safety', 'active', NOW()),
    ('DUMMY-B2', 'Gudang Dummy B2', 'Rak dummy untuk tools', 'active', NOW());

SET @catSafety = (SELECT id FROM item_categories WHERE category_code = 'DUMMY-SAFETY');
SET @catElect = (SELECT id FROM item_categories WHERE category_code = 'DUMMY-ELECT');
SET @unitPcs = (SELECT id FROM item_units WHERE unit_code = 'DUM-PCS');
SET @unitUnt = (SELECT id FROM item_units WHERE unit_code = 'DUM-UNT');
SET @locA = (SELECT id FROM warehouse_locations WHERE location_code = 'DUMMY-A1');
SET @locB = (SELECT id FROM warehouse_locations WHERE location_code = 'DUMMY-B2');

INSERT IGNORE INTO items
    (item_code, item_name, category_id, unit_id, default_location_id, is_serialized, allow_mac_address, minimum_stock, description, status, created_by, created_at)
VALUES
    ('DUMMY-HELMET', 'Safety Helmet Dummy', @catSafety, @unitPcs, @locA, 0, 0, 20, 'Dummy item untuk test barang masuk/keluar', 'active', 1, NOW()),
    ('DUMMY-GLOVES', 'Cut Resistant Gloves Dummy', @catSafety, @unitPcs, @locA, 0, 0, 30, 'Dummy consumable untuk test low stock dan adjustment', 'active', 1, NOW()),
    ('DUMMY-METER', 'Digital Clamp Meter Dummy', @catElect, @unitUnt, @locB, 1, 1, 2, 'Dummy device serial/MAC untuk test SN dan MAC', 'active', 1, NOW());

SET @roleSup = (SELECT id FROM app_roles WHERE role_code = 'WAREHOUSE_SUPERVISOR');
SET @roleOp = (SELECT id FROM app_roles WHERE role_code = 'WAREHOUSE_OPERATOR');
SET @roleTech = (SELECT id FROM app_roles WHERE role_code = 'TECHNICIAN');
SET @roleCustSup = (SELECT id FROM app_roles WHERE role_code = 'CUSTOMER_SUPERVISOR');
SET @roleCustSp = (SELECT id FROM app_roles WHERE role_code = 'CUSTOMER_SUPERINTENDENT');
SET @custAcme = (SELECT id FROM warehouse_customers WHERE customer_code = 'DUMMY-ACME');

INSERT IGNORE INTO app_users
    (role_id, company_side, customer_id, position_title, full_name, username, email, password_hash, phone, status, created_at)
VALUES
    (@roleSup, 'MANAGER', NULL, 'Warehouse Supervisor', 'Dummy Warehouse Supervisor', 'dummy.supervisor', 'dummy.supervisor@example.test', @hash, '0811999101', 'active', NOW()),
    (@roleOp, 'MANAGER', NULL, 'Warehouse Admin / Operator', 'Dummy Warehouse Operator', 'dummy.operator', 'dummy.operator@example.test', @hash, '0811999102', 'active', NOW()),
    (@roleTech, 'MANAGER', NULL, 'Technician', 'Dummy Technician', 'dummy.technician', 'dummy.technician@example.test', @hash, '0811999103', 'active', NOW()),
    (@roleCustSup, 'OWNER', @custAcme, 'Customer Supervisor', 'Dummy Customer Supervisor', 'dummy.customer.supervisor', 'dummy.customer.supervisor@example.test', @hash, '0811999201', 'active', NOW()),
    (@roleCustSp, 'OWNER', @custAcme, 'Customer Superintendent', 'Dummy Customer Superintendent', 'dummy.customer.superintendent', 'dummy.customer.superintendent@example.test', @hash, '0811999202', 'active', NOW());

SET @helmet = (SELECT id FROM items WHERE item_code = 'DUMMY-HELMET');
SET @gloves = (SELECT id FROM items WHERE item_code = 'DUMMY-GLOVES');
SET @meter = (SELECT id FROM items WHERE item_code = 'DUMMY-METER');
SET @supervisor = (SELECT id FROM app_users WHERE username = 'dummy.supervisor');

INSERT IGNORE INTO stock_transactions
    (trx_no, trx_type, trx_date, customer_id, status, giver_name, receiver_name, reference_no, notes, posted_at, posted_by, created_by, created_at)
VALUES
    ('DUMMY-IN-001', 'IN', '2026-06-05 08:00:00', @custAcme, 'POSTED', 'SPV A Dummy', 'Operator Gudang B Dummy', 'DN-DUMMY-001', 'Dummy barang masuk A ke B untuk cek export dan stok', NOW(), 1, 1, NOW()),
    ('DUMMY-OUT-001', 'OUT', '2026-06-05 10:00:00', @custAcme, 'POSTED', 'Operator Gudang B Dummy', 'Teknisi B Dummy', 'MR-DUMMY-001', 'Dummy barang keluar internal B ke teknisi', NOW(), 1, 1, NOW()),
    ('DUMMY-USED-001', 'USED_PICKUP', '2026-06-05 10:30:00', @custAcme, 'POSTED', 'Operator Gudang B Dummy', 'SPV A Dummy', 'USED-DUMMY-001', 'Dummy pengambilan barang bekas dari B ke A', NOW(), 1, 1, NOW()),
    ('DUMMY-ADJ-001', 'ADJUSTMENT', '2026-06-05 11:00:00', @custAcme, 'SUBMITTED', 'Dummy Warehouse Operator', 'Warehouse', 'ADJ-DUMMY-001', 'Dummy adjustment menunggu approval internal B', NULL, NULL, 1, NOW()),
    ('DUMMY-OPN-001', 'OPNAME', '2026-06-05 12:00:00', @custAcme, 'INTERNAL_APPROVED', 'Dummy Warehouse Operator', 'Warehouse', 'OPN-DUMMY-001', 'Dummy opname sudah approval B dan menunggu approval A', NULL, NULL, 1, NOW());

SET @trxIn = (SELECT id FROM stock_transactions WHERE trx_no = 'DUMMY-IN-001');
SET @trxOut = (SELECT id FROM stock_transactions WHERE trx_no = 'DUMMY-OUT-001');
SET @trxUsed = (SELECT id FROM stock_transactions WHERE trx_no = 'DUMMY-USED-001');
SET @trxAdj = (SELECT id FROM stock_transactions WHERE trx_no = 'DUMMY-ADJ-001');
SET @trxOpn = (SELECT id FROM stock_transactions WHERE trx_no = 'DUMMY-OPN-001');

INSERT INTO stock_transaction_items
    (transaction_id, item_id, item_code_snapshot, item_name_snapshot, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, serial_no, mac_address, remarks, created_at)
SELECT @trxIn, @helmet, 'DUMMY-HELMET', 'Safety Helmet Dummy', @locA, 'new', 100, 0, 0, 100, NULL, NULL, 'Initial dummy receipt A to B', NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_transaction_items WHERE transaction_id = @trxIn AND item_id = @helmet);

INSERT INTO stock_transaction_items
    (transaction_id, item_id, item_code_snapshot, item_name_snapshot, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, serial_no, mac_address, remarks, created_at)
SELECT @trxIn, @gloves, 'DUMMY-GLOVES', 'Cut Resistant Gloves Dummy', @locA, 'new', 60, 0, 0, 60, NULL, NULL, 'Initial dummy receipt A to B', NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_transaction_items WHERE transaction_id = @trxIn AND item_id = @gloves);

INSERT INTO stock_transaction_items
    (transaction_id, item_id, item_code_snapshot, item_name_snapshot, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, serial_no, mac_address, remarks, created_at)
SELECT @trxIn, @meter, 'DUMMY-METER', 'Digital Clamp Meter Dummy', @locB, 'new', 5, 0, 0, 5, 'MTR-DUMMY-001', 'AA:BB:CC:00:00:01', 'Device receipt dummy', NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_transaction_items WHERE transaction_id = @trxIn AND item_id = @meter);

INSERT INTO stock_transaction_items
    (transaction_id, item_id, item_code_snapshot, item_name_snapshot, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, serial_no, mac_address, remarks, created_at)
SELECT @trxOut, @helmet, 'DUMMY-HELMET', 'Safety Helmet Dummy', @locA, 'new', 0, 12, 100, 88, NULL, NULL, 'Issued from B warehouse to B technician', NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_transaction_items WHERE transaction_id = @trxOut AND item_id = @helmet);

INSERT INTO stock_transaction_items
    (transaction_id, item_id, item_code_snapshot, item_name_snapshot, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, serial_no, mac_address, remarks, created_at)
SELECT @trxOut, @meter, 'DUMMY-METER', 'Digital Clamp Meter Dummy', @locB, 'new', 0, 1, 5, 4, 'MTR-DUMMY-001', 'AA:BB:CC:00:00:01', 'Issued for field calibration', NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_transaction_items WHERE transaction_id = @trxOut AND item_id = @meter);

INSERT INTO stock_transaction_items
    (transaction_id, item_id, item_code_snapshot, item_name_snapshot, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, serial_no, mac_address, remarks, created_at)
SELECT @trxUsed, @helmet, 'DUMMY-HELMET', 'Safety Helmet Dummy', @locA, 'used', 0, 3, 0, 0, NULL, NULL, 'Used item pickup B to A sample', NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_transaction_items WHERE transaction_id = @trxUsed AND item_id = @helmet);

INSERT INTO stock_transaction_items
    (transaction_id, item_id, item_code_snapshot, item_name_snapshot, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, serial_no, mac_address, remarks, created_at)
SELECT @trxAdj, @gloves, 'DUMMY-GLOVES', 'Cut Resistant Gloves Dummy', @locA, 'new', 0, 5, 60, 55, NULL, NULL, 'Proposed correction, pending B approval', NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_transaction_items WHERE transaction_id = @trxAdj AND item_id = @gloves);

INSERT INTO stock_transaction_items
    (transaction_id, item_id, item_code_snapshot, item_name_snapshot, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, serial_no, mac_address, remarks, created_at)
SELECT @trxOpn, @helmet, 'DUMMY-HELMET', 'Safety Helmet Dummy', @locA, 'new', 0, 2, 88, 86, NULL, NULL, 'Physical count found 86 pcs, waiting A approval', NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_transaction_items WHERE transaction_id = @trxOpn AND item_id = @helmet);

INSERT INTO stock_balances
    (customer_id, item_id, location_id, condition_status, current_qty, last_transaction_id, last_movement_at, created_at, updated_at)
VALUES
    (@custAcme, @helmet, @locA, 'new', 88, @trxOut, '2026-06-05 10:00:00', NOW(), NOW()),
    (@custAcme, @gloves, @locA, 'new', 60, @trxIn, '2026-06-05 08:00:00', NOW(), NOW()),
    (@custAcme, @meter, @locB, 'new', 4, @trxOut, '2026-06-05 10:00:00', NOW(), NOW())
ON DUPLICATE KEY UPDATE
    current_qty = VALUES(current_qty),
    last_transaction_id = VALUES(last_transaction_id),
    last_movement_at = VALUES(last_movement_at),
    updated_at = NOW();

SET @tiInHelmet = (SELECT id FROM stock_transaction_items WHERE transaction_id = @trxIn AND item_id = @helmet LIMIT 1);
SET @tiInGloves = (SELECT id FROM stock_transaction_items WHERE transaction_id = @trxIn AND item_id = @gloves LIMIT 1);
SET @tiInMeter = (SELECT id FROM stock_transaction_items WHERE transaction_id = @trxIn AND item_id = @meter LIMIT 1);
SET @tiOutHelmet = (SELECT id FROM stock_transaction_items WHERE transaction_id = @trxOut AND item_id = @helmet LIMIT 1);
SET @tiOutMeter = (SELECT id FROM stock_transaction_items WHERE transaction_id = @trxOut AND item_id = @meter LIMIT 1);

INSERT INTO stock_ledgers
    (transaction_id, transaction_item_id, trx_no, trx_type, trx_date, customer_id, item_id, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, movement_note, created_by, created_at)
SELECT @trxIn, @tiInHelmet, 'DUMMY-IN-001', 'IN', '2026-06-05 08:00:00', @custAcme, @helmet, @locA, 'new', 100, 0, 0, 100, 'Dummy initial receipt A to B', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_ledgers WHERE transaction_id = @trxIn AND transaction_item_id = @tiInHelmet);

INSERT INTO stock_ledgers
    (transaction_id, transaction_item_id, trx_no, trx_type, trx_date, customer_id, item_id, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, movement_note, created_by, created_at)
SELECT @trxIn, @tiInGloves, 'DUMMY-IN-001', 'IN', '2026-06-05 08:00:00', @custAcme, @gloves, @locA, 'new', 60, 0, 0, 60, 'Dummy initial receipt A to B', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_ledgers WHERE transaction_id = @trxIn AND transaction_item_id = @tiInGloves);

INSERT INTO stock_ledgers
    (transaction_id, transaction_item_id, trx_no, trx_type, trx_date, customer_id, item_id, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, movement_note, created_by, created_at)
SELECT @trxIn, @tiInMeter, 'DUMMY-IN-001', 'IN', '2026-06-05 08:00:00', @custAcme, @meter, @locB, 'new', 5, 0, 0, 5, 'Dummy device receipt', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_ledgers WHERE transaction_id = @trxIn AND transaction_item_id = @tiInMeter);

INSERT INTO stock_ledgers
    (transaction_id, transaction_item_id, trx_no, trx_type, trx_date, customer_id, item_id, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, movement_note, created_by, created_at)
SELECT @trxOut, @tiOutHelmet, 'DUMMY-OUT-001', 'OUT', '2026-06-05 10:00:00', @custAcme, @helmet, @locA, 'new', 0, 12, 100, 88, 'Dummy issue internal B', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_ledgers WHERE transaction_id = @trxOut AND transaction_item_id = @tiOutHelmet);

INSERT INTO stock_ledgers
    (transaction_id, transaction_item_id, trx_no, trx_type, trx_date, customer_id, item_id, location_id, condition_status, qty_in, qty_out, stock_before, stock_after, movement_note, created_by, created_at)
SELECT @trxOut, @tiOutMeter, 'DUMMY-OUT-001', 'OUT', '2026-06-05 10:00:00', @custAcme, @meter, @locB, 'new', 0, 1, 5, 4, 'Dummy device issue internal B', 1, NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_ledgers WHERE transaction_id = @trxOut AND transaction_item_id = @tiOutMeter);

INSERT INTO stock_transaction_approvals
    (transaction_id, approval_stage, action, approved_by, approval_note, ip_address, user_agent, approval_hash, created_at)
SELECT @trxOpn, 'INTERNAL', 'APPROVED', @supervisor, 'Dummy approval B untuk opname; menunggu approval A', '127.0.0.1', 'Dummy Seed', SHA2(CONCAT(@trxOpn, 'INTERNAL', 'APPROVED', @supervisor), 256), NOW()
WHERE NOT EXISTS (SELECT 1 FROM stock_transaction_approvals WHERE transaction_id = @trxOpn AND approval_stage = 'INTERNAL');
