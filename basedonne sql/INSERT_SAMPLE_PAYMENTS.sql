-- Add sample payment data for testing the earnings chart
-- Run this if your payer table is empty

-- First, let's check the structure
SHOW COLUMNS FROM payer;

-- Insert sample payment data for the last 6 months
-- Replace 1 with an actual user ID from your user table

INSERT INTO payer (id, methode, adresse, ville, pf, currency, date_paiement) VALUES
(1, 'Carte bancaire', '123 Rue de Paris', 'Paris', 150.00, 'EUR', DATE_SUB(NOW(), INTERVAL 5 MONTH)),
(1, 'PayPal', '456 Avenue des Champs', 'Lyon', 320.50, 'EUR', DATE_SUB(NOW(), INTERVAL 4 MONTH)),
(1, 'Carte bancaire', '789 Boulevard Saint-Michel', 'Marseille', 275.30, 'EUR', DATE_SUB(NOW(), INTERVAL 3 MONTH)),
(1, 'Carte bancaire', '321 Rue Victor Hugo', 'Toulouse', 450.00, 'EUR', DATE_SUB(NOW(), INTERVAL 2 MONTH)),
(1, 'PayPal', '654 Avenue Foch', 'Nice', 380.75, 'EUR', DATE_SUB(NOW(), INTERVAL 1 MONTH)),
(1, 'Carte bancaire', '987 Rue de la République', 'Paris', 520.00, 'EUR', NOW());

-- Verify the data was inserted
SELECT 
    DATE_FORMAT(date_paiement, '%Y-%m') as month,
    COUNT(*) as orders,
    SUM(pf) as total_revenue
FROM payer
GROUP BY DATE_FORMAT(date_paiement, '%Y-%m')
ORDER BY month DESC;
