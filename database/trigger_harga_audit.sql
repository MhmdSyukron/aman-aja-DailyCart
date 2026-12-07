DROP TRIGGER IF EXISTS log_harga;
DROP TRIGGER IF EXISTS log_insert_harga;
DROP TRIGGER IF EXISTS log_delete_harga;

DELIMITER //

CREATE TRIGGER log_insert_harga
AFTER INSERT ON produk
FOR EACH ROW
BEGIN
    INSERT INTO harga_log (id_produk, harga_lama, harga_baru)
    VALUES (NEW.id_produk, 0, NEW.harga_jual);
END//

CREATE TRIGGER log_delete_harga
AFTER DELETE ON produk
FOR EACH ROW
BEGIN
    INSERT INTO harga_log (id_produk, harga_lama, harga_baru)
    VALUES (OLD.id_produk, OLD.harga_jual, 0);
END//

DELIMITER ;
