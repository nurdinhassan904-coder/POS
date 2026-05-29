<?php
include('db.php'); // Hakikisha db.php ipo kwenye folder la Silab Tech

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Pata data za mauzo na jina la bidhaa
    $res = $conn->query("SELECT sales.*, invertory.product_name FROM sales 
                        JOIN invertory ON sales.product_id = invertory.id 
                        WHERE sales.id = '$id'");
    $data = $res->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>RISITI #<?php echo $id; ?></title>
    <style>
        /* Mpangilio wa risiti ya karatasi ndogo (Thermal Printer) */
        body { 
            width: 280px; 
            font-family: 'Courier New', Courier, monospace; 
            font-size: 13px; 
            margin: 0 auto;
            padding: 10px;
        }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        hr { border-top: 1px dashed #000; }
        table { width: 100%; margin-top: 10px; }
        .footer { margin-top: 20px; font-size: 11px; }
        
        /* Inaficha kitufe cha kurudi wakati wa ku-print */
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="text-center">
        <div class="bold" style="font-size: 16px;">HES ELECTRICAL & POS</div>
        <div>Morogoro, Tanzania</div>
        <div>Simu: +255 7xx xxx xxx</div>
        <hr>
        <div class="bold">RISITI YA MAUZO</div>
        <div>Namba: #<?php echo $id; ?></div>
    </div>

    <hr>
    
    <table>
        <tr>
            <td class="bold">Bidhaa:</td>
            <td style="text-align: right;"><?php echo strtoupper($data['product_name']); ?></td>
        </tr>
        <tr>
            <td class="bold">Idadi:</td>
            <td style="text-align: right;"><?php echo $data['quantity']; ?></td>
        </tr>
        <tr>
            <td class="bold">Malipo:</td>
            <td style="text-align: right;"><?php echo $data['payment_method']; ?></td>
        </tr>
        <tr style="font-size: 15px;">
            <td class="bold">JUMLA:</td>
            <td class="bold" style="text-align: right;">Tsh <?php echo number_format($data['total_price']); ?></td>
        </tr>
    </table>

    <hr>

    <div class="footer text-center">
        <div>Tarehe: <?php echo date('d/m/Y H:i'); ?></div>
        <br>
        <div class="bold">ASANTE NA KARIBU TENA!</div>
        <div>Bidhaa zilizouzwa hazirudishwi.</div>
    </div>

    <div class="text-center no-print" style="margin-top: 20px;">
        <button onclick="window.location.href='make_sale.php'" style="padding: 10px; cursor: pointer;">
            Rudi Kwenye Mauzo
        </button>
    </div>

</body>
</html>