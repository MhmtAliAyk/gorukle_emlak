USE gorukle_emlak;
UPDATE ilanlar SET resim = 'ornek1.jpg' WHERE id = 1 AND resim IS NULL;
UPDATE ilanlar SET resim = 'ornek2.jpg' WHERE id = 2 AND resim IS NULL;
UPDATE ilanlar SET resim = 'ornek3.jpg' WHERE id = 3 AND resim IS NULL;
