CREATE TRIGGER `restore_items_count` AFTER DELETE ON `order_items`
 FOR EACH ROW BEGIN
        
        DECLARE qty_predefined integer;

        SELECT items.qty_predefined INTO qty_predefined FROM items WHERE items.item_id = OLD.item_id;    

        IF qty_predefined = 1 THEN

            IF OLD.transaction_type_id IN (1,11) THEN
            
            UPDATE items SET available_qty = (available_qty + OLD.qty) WHERE item_id = OLD.item_id;
            
            ELSEIF OLD.transaction_type_id IN (2) THEN
                            
            UPDATE items SET available_qty = (available_qty - OLD.qty) WHERE item_id = OLD.item_id;
                    
            END IF;
        END IF;

    END






    CREATE TRIGGER `update_items_qty` AFTER INSERT ON `order_items`
 FOR EACH ROW BEGIN
    
    DECLARE qty_predefined integer;
    DECLARE avg_buying_price double;
    DECLARE recipe_code varchar(30) DEFAULT 'NA';

    SELECT items.qty_predefined INTO qty_predefined FROM items WHERE items.item_id = NEW.item_id;    

    IF qty_predefined = 1 THEN

        IF NEW.transaction_type_id IN (1,11) THEN
        
        UPDATE items SET available_qty = (available_qty - NEW.qty) WHERE item_id = NEW.item_id;
        
        ELSEIF NEW.transaction_type_id IN (2) THEN
            
        SELECT AVG(buying_price) INTO avg_buying_price FROM order_items WHERE transaction_type_id IN (2) AND item_id = NEW.item_id;
           
        UPDATE items SET available_qty = (available_qty + NEW.qty), buying_price = avg_buying_price WHERE item_id = NEW.item_id;
                
        END IF;
    END IF;
   
  END






  CREATE TRIGGER `orders_autoincrement` AFTER INSERT ON `orders`
 FOR EACH ROW UPDATE orgs SET orders_autoincrement = orders_autoincrement + 1 WHERE org_id = NEW.org_id