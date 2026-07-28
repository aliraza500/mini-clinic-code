<?php
include 'connect.php';

// Session check
if(!isset($_SESSION['uid'])){
    header('Location: index.php');
    exit();
}

$showLabels = false;
$itemName = "";
$itemBarcode = "";

if(isset($_POST['btnGenerateLabel'])){
    $itemName    = mysqli_real_escape_string($conn, $_POST['item_name']);
    $itemBarcode = mysqli_real_escape_string($conn, $_POST['item_barcode']);
    $showLabels  = true;
} else {
    // Default 6-digit random number for testing
    $randomBarcodeNumber = rand(100000, 999999);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Sticker Label</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .label-card { 
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.08); 
            background: white;
            margin-top: 20px; 
            }
        .sticker-box { 
             border: 2px dashed #ccd1d9;
             padding: 20px; 
             border-radius: 8px; 
             background-color: #fafbfc; 
             max-width: 320px;
             margin: 0 auto; 
             text-align: center; }

        .font-weight-bold { 
            font-weight: bold; 
        }
        
        @media print {
            body * { visibility: hidden; }
            .print-area, .print-area * { visibility: visible; }

            .print-area {
                position: absolute; 
                left: 50%; top: 20px;
                transform: translateX(-50%); 
                width: 100%; 
                text-align: center; 
            }

            .no-print { 
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <?php include 'header.php' ?>
    </div>

    <div class="container mt-4">
        <div class="row justify-content-center">
            
            <div class="col-md-7 mb-4 no-print">
                <div class="card label-card">
                    <div class="card-header bg-primary text-white p-3">
                        <h5 class="mb-0"><i class="fa-solid fa-barcode me-2"></i>Generate Barcode & QR Sticker</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="label.php" method="post">
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">Item / Patient Name</label>
                                <input type="text" name="item_name" class="form-control" placeholder="E.g., Panadol" 
                    value="<?= htmlspecialchars($itemName) ?>" required>
                            </div>
                            
                            <div class="form-group mb-4">
                                <label class="font-weight-bold">Barcode Number (Readonly)</label>
                                <input type="number" name="item_barcode" class="form-control"
                     value="<?= isset($randomBarcodeNumber) ? $randomBarcodeNumber : htmlspecialchars($_POST['item_barcode']) ?>" readonly>
                            </div>

                            <button type="submit" name="btnGenerateLabel" class="btn btn-primary w-100 py-2">
                                <i class="fa-solid fa-arrows-rotate me-2"></i>Generate Sticker Below
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-7 mb-5 text-center">
                <?php if($showLabels): ?>
                    <div class="card label-card p-4 shadow-sm border">
                        <div class="sticker-box print-area">
                            <h6 class="mb-2 text-uppercase font-weight-bold" style="letter-spacing: 1px; color: #333;">MiniClinic Label</h6>
                            <p class="mb-3 text-muted small"><strong>Description:</strong> <?= htmlspecialchars($itemName) ?></p>
                            
                            <div class="mb-3">
                                <img src="https://quickchart.io/qr?text=<?= urlencode($itemBarcode) ?>" alt="QR Code" style="width: 120px; height: 120px;">
                                <small class="text-muted d-block mt-1">Scan via Mobile Camera / QR Scanner</small>
                            </div>
                            
                            <hr style="border-top: 1px dashed #ccc;">
                            
                            <div class="mb-2">
                                <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text=<?= urlencode($itemBarcode) ?>&scale=2&height=10&includetext=false" alt="Barcode Lines" style="max-width: 100%; height: 50px;">
                            </div>
                            
                            <span class="font-weight-bold d-block text-dark" style="letter-spacing: 4px; font-size: 14px;"><?= htmlspecialchars($itemBarcode) ?></span>
                        </div>
                        
                        <div class="no-print mt-3">
                            <button onclick="window.print()" class="btn btn-success px-5 py-2">
                                <i class="fa-solid fa-print me-2"></i>Print Sticker Now
                            </button>
                            <a href="label.php" class="btn btn-secondary px-3 py-2 ms-2">Reset</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center text-muted py-4 no-print border rounded bg-white p-3">
                        <i class="fa-solid fa-qrcode fa-3x mb-3 text-light"></i>
                        <p class="mb-0">Form fill karke generate karein, sticker layout yahan display ho jayega.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

</body>
</html>