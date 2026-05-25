<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['vw_daily_sales', 'vw_no_movement_products', 'vw_critical_stock', 'vw_top_selling_products'] as $view) {
            DB::statement("DROP VIEW IF EXISTS {$view}");
        }

        DB::statement(<<<'SQL'
CREATE VIEW vw_top_selling_products AS
SELECT
  p.id,
  p.name,
  p.barcode,
  c.name           AS category,
  SUM(sd.quantity) AS total_sold,
  SUM(sd.subtotal) AS total_revenue
FROM sale_details sd
  INNER JOIN products   p ON p.id = sd.product_id
  INNER JOIN categories c ON c.id = p.category_id
GROUP BY p.id, p.name, p.barcode, c.name
ORDER BY total_sold DESC
SQL);

        DB::statement(<<<'SQL'
CREATE VIEW vw_critical_stock AS
SELECT
  p.id,
  p.name,
  p.barcode,
  c.name                  AS category,
  p.stock,
  p.stock_min,
  (p.stock_min - p.stock) AS units_needed,
  s.name                  AS suggested_supplier
FROM products p
  INNER JOIN categories c ON c.id = p.category_id
  LEFT JOIN reception_details rd
    ON rd.product_id = p.id
    AND rd.id = (
      SELECT MAX(rd2.id)
      FROM reception_details rd2
      WHERE rd2.product_id = p.id
    )
  LEFT JOIN receptions r ON r.id = rd.reception_id
  LEFT JOIN suppliers  s ON s.id = r.supplier_id
WHERE p.stock <= p.stock_min
ORDER BY units_needed DESC
SQL);

        DB::statement(<<<'SQL'
CREATE VIEW vw_no_movement_products AS
SELECT
  p.id,
  p.name,
  p.barcode,
  c.name                        AS category,
  p.stock,
  p.created_at,
  DATEDIFF(NOW(), p.created_at) AS days_in_system,
  p.sale_price,
  (p.stock * p.sale_price)      AS stock_value_at_risk
FROM products p
  INNER JOIN categories c ON c.id = p.category_id
WHERE p.id NOT IN (
  SELECT DISTINCT product_id
  FROM stock_movements
  WHERE type = 'OUT'
    AND date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
)
ORDER BY days_in_system DESC
SQL);

        DB::statement(<<<'SQL'
CREATE VIEW vw_daily_sales AS
SELECT
  DATE(date)                                             AS day,
  COUNT(*)                                               AS total_transactions,
  SUM(total)                                             AS total_revenue,
  ROUND(AVG(total), 2)                                   AS avg_ticket,
  SUM(CASE WHEN type = 'BOLETA'  THEN total ELSE 0 END) AS boletas_revenue,
  SUM(CASE WHEN type = 'FACTURA' THEN total ELSE 0 END) AS facturas_revenue,
  SUM(CASE WHEN type = 'QUICK'   THEN total ELSE 0 END) AS quick_revenue,
  COUNT(CASE WHEN type = 'BOLETA'  THEN 1 END)          AS boletas_count,
  COUNT(CASE WHEN type = 'FACTURA' THEN 1 END)          AS facturas_count,
  COUNT(CASE WHEN type = 'QUICK'   THEN 1 END)          AS quick_count
FROM sales
WHERE date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
GROUP BY DATE(date)
ORDER BY day DESC
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS vw_daily_sales');
        DB::statement('DROP VIEW IF EXISTS vw_no_movement_products');
        DB::statement('DROP VIEW IF EXISTS vw_critical_stock');
        DB::statement('DROP VIEW IF EXISTS vw_top_selling_products');
    }
};
