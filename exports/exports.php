<?php
require_once('C:\xampp1\htdocs\ims\TCPDF-main\tcpdf.php');
require '../db/connection.php';

if (isset($_POST['export_orders'])) {
    // Fetch order details from the database
    $query = "
        SELECT 
            o.id, 
            p.name AS product_name, 
            o.quantity_ordered, 
            o.quantity_received, 
            s.name AS supplier_name, 
            o.status, 
            o.created_by AS ordered_by, 
            o.created_at, 
            o.updated_at 
        FROM orders o
        JOIN products p ON o.product_id = p.id
        JOIN suppliers s ON o.supplier_id = s.id
    ";
    
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        // Create new PDF instance
        $pdf = new TCPDF();
        
        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Your Company');
        $pdf->SetTitle('Efficient Inventory Management | Orders Report');
        $pdf->SetSubject('Orders Report');
        
        // Add a page
        $pdf->AddPage();

        // Set font
        $pdf->SetFont('helvetica', '', 8);

        // Add title
        $pdf->Cell(0, 10, 'Orders Report', 0, 1, 'C');
        
        // Add table headers
        $pdf->Ln(5);
        $pdf->Cell(15, 10, 'Order ID', 1, 0, 'C');
        $pdf->Cell(40, 10, 'Product Name', 1, 0, 'C');
        $pdf->Cell(20, 10, 'Qty Ordered', 1, 0, 'C');
        $pdf->Cell(20, 10, 'Qty Received', 1, 0, 'C');
        $pdf->Cell(30, 10, 'Supplier Name', 1, 0, 'C');
        $pdf->Cell(40, 10, 'Ordered By', 1, 0, 'C');
        $pdf->Cell(30, 10, 'Status', 1, 0, 'C');
        $pdf->Ln();

        // Add rows with order data
        while ($row = $result->fetch_assoc()) {
            $pdf->Cell(15, 10, $row['id'], 1, 0, 'C');
            $pdf->Cell(40, 10, $row['product_name'], 1, 0, 'L');
            $pdf->Cell(20, 10, $row['quantity_ordered'], 1, 0, 'C');
            $pdf->Cell(20, 10, $row['quantity_received'], 1, 0, 'C');
            $pdf->Cell(30, 10, $row['supplier_name'], 1, 0, 'L');
            $pdf->Cell(40, 10, $row['ordered_by'], 1, 0, 'L');
            $pdf->Cell(30, 10, $row['status'], 1, 0, 'C');
            $pdf->Ln();
        }

        // Output the PDF as a download
        $pdf->Output('orders_report.pdf', 'I');
    } else {
        echo "No data found.";
    }

    exit();
}
elseif(isset($_POST['export_products'])) {
    // Fetch product details from the database
    $query = "
        SELECT 
            id, 
            name, 
            category, 
            quantity, 
            supplier_id, 
            created_at, 
            updated_at 
        FROM products
    ";
    
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        // Create new PDF instance
        $pdf = new TCPDF();
        
        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Your Company');
        $pdf->SetTitle('Efficient Inventory Management | Products Report');
        $pdf->SetSubject('Products Report');
        
        // Add a page
        $pdf->AddPage();

        // Set font
        $pdf->SetFont('helvetica', '', 8);

        // Add title
        $pdf->Cell(0, 10, 'Products Report', 0, 1, 'C');
        
        // Add table headers
        $pdf->Ln(5);
        $pdf->Cell(20, 10, 'Product ID', 1, 0, 'C');
        $pdf->Cell(50, 10, 'Product Name', 1, 0, 'C');
        $pdf->Cell(40, 10, 'Category', 1, 0, 'C');
        $pdf->Cell(30, 10, 'Quantity', 1, 0, 'C');
        $pdf->Cell(40, 10, 'Supplier ID', 1, 0, 'C');
        $pdf->Ln();

        // Add rows with product data
        while ($row = $result->fetch_assoc()) {
            $pdf->Cell(20, 10, $row['id'], 1, 0, 'C');
            $pdf->Cell(50, 10, $row['name'], 1, 0, 'L');
            $pdf->Cell(40, 10, $row['category'], 1, 0, 'L');
            $pdf->Cell(30, 10, $row['quantity'], 1, 0, 'C');
            $pdf->Cell(40, 10, $row['supplier_id'], 1, 0, 'C');
            $pdf->Ln();
        }

        // Output the PDF as a download
        $pdf->Output('products_report.pdf', 'I');
    } else {
        echo "No data found.";
    }

    exit();
}

elseif(isset($_POST['export_suppliers'])) {
    // Fetch supplier details from the database
    $query = "
        SELECT 
            id, 
            name, 
            email, 
            phone, 
            address, 
            created, 
            updated 
        FROM suppliers
    ";
    
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        // Create new PDF instance
        $pdf = new TCPDF();
        
        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Your Company');
        $pdf->SetTitle('Efficient Inventory Management | Suppliers Report');
        $pdf->SetSubject('Suppliers Report');
        
        // Add a page
        $pdf->AddPage();

        // Set font
        $pdf->SetFont('helvetica', '', 8);

        // Add title
        $pdf->Cell(0, 10, 'Suppliers Report', 0, 1, 'C');
        
        // Add table headers
        $pdf->Ln(5);
        $pdf->Cell(20, 10, 'Supplier ID', 1, 0, 'C');
        $pdf->Cell(40, 10, 'Name', 1, 0, 'C');
        $pdf->Cell(40, 10, 'Email', 1, 0, 'C');
        $pdf->Cell(30, 10, 'Phone', 1, 0, 'C');
        $pdf->Cell(60, 10, 'Address', 1, 0, 'C');
        $pdf->Ln();

        // Add rows with supplier data
        while ($row = $result->fetch_assoc()) {
            $pdf->Cell(20, 10, $row['id'], 1, 0, 'C');
            $pdf->Cell(40, 10, $row['name'], 1, 0, 'L');
            $pdf->Cell(40, 10, $row['email'], 1, 0, 'L');
            $pdf->Cell(30, 10, $row['phone'], 1, 0, 'C');
            $pdf->Cell(60, 10, $row['address'], 1, 0, 'L');
            $pdf->Ln();
        }

        // Output the PDF as a download
        $pdf->Output('suppliers_report.pdf', 'I');
    } else {
        echo "No data found.";
    }

    exit();
}
?>
