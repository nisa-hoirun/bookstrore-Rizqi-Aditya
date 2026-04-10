<?php
session_start();
include "../config/koneksi.php";

$id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #e8f5e9 0%, #ffffff 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        /* Container */
        .upload-container {
            max-width: 500px;
            margin: 0 auto;
        }
        
        /* Card */
        .upload-card {
            background: white;
            border-radius: 32px;
            padding: 32px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            border: 1px solid rgba(46,125,50,0.08);
            animation: fadeIn 0.4s ease;
        }
        
        /* Header */
        .upload-header {
            text-align: center;
            margin-bottom: 28px;
        }
        
        .icon-circle {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }
        
        .icon-circle i {
            font-size: 2rem;
            color: #2e7d32;
        }
        
        .upload-header h3 {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1a2e1a;
            margin-bottom: 6px;
        }
        
        .upload-header p {
            font-size: 0.85rem;
            color: #7a8a7a;
        }
        
        /* Info Pesanan */
        .order-info {
            background: #f8faf8;
            border-radius: 20px;
            padding: 16px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .order-label {
            font-size: 0.8rem;
            color: #7a8a7a;
        }
        
        .order-number {
            font-size: 1rem;
            font-weight: 700;
            color: #2e7d32;
            background: #e8f5e9;
            padding: 4px 12px;
            border-radius: 30px;
        }
        
        /* Upload Area */
        .upload-area {
            border: 2px dashed #c8e6c9;
            border-radius: 20px;
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #fefef8;
            margin-bottom: 20px;
        }
        
        .upload-area:hover {
            border-color: #4caf50;
            background: #f8faf8;
        }
        
        .upload-area i {
            font-size: 3rem;
            color: #c8e6c9;
            margin-bottom: 12px;
            transition: color 0.3s;
        }
        
        .upload-area:hover i {
            color: #4caf50;
        }
        
        .upload-area .upload-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }
        
        .upload-area .upload-sub {
            font-size: 0.7rem;
            color: #aaa;
        }
        
        .file-input {
            display: none;
        }
        
        /* Preview Image */
        .preview-container {
            text-align: center;
            margin-bottom: 20px;
            display: none;
        }
        
        .preview-img {
            max-width: 180px;
            max-height: 180px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border: 3px solid #4caf50;
        }
        
        .preview-label {
            font-size: 0.75rem;
            color: #2e7d32;
            margin-top: 8px;
            display: block;
        }
        
        /* Button */
        .btn-upload {
            background: linear-gradient(135deg, #2e7d32, #4caf50);
            border: none;
            border-radius: 50px;
            padding: 14px 24px;
            font-weight: 700;
            font-size: 0.95rem;
            color: white;
            width: 100%;
            transition: all 0.3s;
            margin-bottom: 12px;
        }
        
        .btn-upload:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(46,125,50,0.35);
        }
        
        .btn-upload:disabled {
            background: #c8e6c9;
            cursor: not-allowed;
        }
        
        .btn-back {
            background: transparent;
            border: 2px solid #e8ece8;
            border-radius: 50px;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 0.9rem;
            color: #7a8a7a;
            width: 100%;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s;
        }
        
        .btn-back:hover {
            border-color: #2e7d32;
            color: #2e7d32;
            background: #f8faf8;
        }
        
        /* Alert */
        .alert-custom {
            border-radius: 16px;
            padding: 14px 18px;
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease;
        }
        
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: none;
        }
        
        .alert-danger {
            background: #ffebee;
            color: #f44336;
            border: none;
        }
        
        .alert-custom i {
            font-size: 1.2rem;
        }
        
        /* Tips */
        .tips {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #e8ece8;
        }
        
        .tips-title {
            font-size: 0.7rem;
            font-weight: 600;
            color: #aaa;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        
        .tips-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .tips-list li {
            font-size: 0.7rem;
            color: #aaa;
            margin-bottom: 4px;
        }
        
        .tips-list li i {
            color: #4caf50;
            width: 18px;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="upload-container">
    
    <div class="upload-card">
        
        <!-- Header -->
        <div class="upload-header">
            <div class="icon-circle">
                <i class="fas fa-cloud-upload-alt"></i>
            </div>
            <h3>Upload Bukti Transfer</h3>
            <p>Konfirmasi pembayaran Anda agar pesanan segera diproses</p>
        </div>
        
        <!-- Info Pesanan -->
        <div class="order-info">
            <span class="order-label">
                <i class="fas fa-receipt me-1"></i> No. Pesanan
            </span>
            <span class="order-number">#<?= str_pad($id, 5, '0', STR_PAD_LEFT); ?></span>
        </div>
        
        <form method="POST" enctype="multipart/form-data" id="uploadForm">
            
            <!-- Upload Area -->
            <div class="upload-area" id="uploadArea">
                <i class="fas fa-image"></i>
                <div class="upload-title">Klik atau tarik file ke sini</div>
                <div class="upload-sub">JPG, PNG, JPEG (Max 2MB)</div>
                <input type="file" name="bukti" class="file-input" id="fileInput" accept="image/*" required>
            </div>
            
            <!-- Preview Image -->
            <div class="preview-container" id="previewContainer">
                <img id="previewImg" class="preview-img" src="" alt="Preview">
                <span class="preview-label">
                    <i class="fas fa-check-circle"></i> Gambar siap diupload
                </span>
            </div>
            
            <button type="submit" name="upload" class="btn-upload" id="uploadBtn" disabled>
                <i class="fas fa-paper-plane me-2"></i> Kirim Bukti
            </button>
            
            <a href="index.php" class="btn-back">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
            
        </form>
        
        <!-- Tips -->
        <div class="tips">
            <div class="tips-title">
                <i class="fas fa-lightbulb me-1"></i> Tips
            </div>
            <ul class="tips-list">
                <li><i class="fas fa-check-circle"></i> Pastikan bukti terlihat jelas</li>
                <li><i class="fas fa-check-circle"></i> Foto/invoice dari mobile banking</li>
                <li><i class="fas fa-check-circle"></i> Pesanan akan diproses setelah bukti diverifikasi</li>
            </ul>
        </div>
        
        <?php
        if(isset($_POST['upload'])){
            $file = $_FILES['bukti']['name'];
            $tmp = $_FILES['bukti']['tmp_name'];
            $size = $_FILES['bukti']['size'];
            
            // Validasi file
            $allowed = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
            $ext = pathinfo($file, PATHINFO_EXTENSION);
            
            if(!in_array($ext, $allowed)){
                echo "<div class='alert-custom alert-danger'>
                        <i class='fas fa-exclamation-circle'></i>
                        <span>Format file tidak didukung! Gunakan JPG, JPEG, atau PNG.</span>
                      </div>";
            } elseif($size > 2 * 1024 * 1024){
                echo "<div class='alert-custom alert-danger'>
                        <i class='fas fa-exclamation-circle'></i>
                        <span>Ukuran file terlalu besar! Maksimal 2MB.</span>
                      </div>";
            } else {
                $nama_baru = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '', $file);
                $folder = "../upload/" . $nama_baru;
                
                if(move_uploaded_file($tmp, $folder)){
                    mysqli_query($conn, "UPDATE pesanan SET 
                        bukti='$nama_baru',
                        status='Menunggu Konfirmasi'
                        WHERE id='$id'
                    ");
                    
                    echo "<div class='alert-custom alert-success'>
                            <i class='fas fa-check-circle'></i>
                            <span>✅ Bukti pembayaran berhasil dikirim! Admin akan segera memproses pesanan Anda.</span>
                          </div>
                          <script>
                            document.getElementById('uploadBtn').disabled = true;
                            document.getElementById('uploadBtn').innerHTML = '<i class=\"fas fa-check me-2\"></i> Bukti Terkirim';
                          </script>";
                } else {
                    echo "<div class='alert-custom alert-danger'>
                            <i class='fas fa-exclamation-circle'></i>
                            <span>❌ Upload gagal! Silakan coba lagi.</span>
                          </div>";
                }
            }
        }
        ?>
        
    </div>
    
</div>

<script>
    // Upload Area Click
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const previewContainer = document.getElementById('previewContainer');
    const previewImg = document.getElementById('previewImg');
    const uploadBtn = document.getElementById('uploadBtn');
    
    uploadArea.addEventListener('click', () => {
        fileInput.click();
    });
    
    // Drag & Drop
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.style.borderColor = '#4caf50';
        uploadArea.style.background = '#f0faf0';
    });
    
    uploadArea.addEventListener('dragleave', () => {
        uploadArea.style.borderColor = '#c8e6c9';
        uploadArea.style.background = '#fefef8';
    });
    
    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.style.borderColor = '#c8e6c9';
        uploadArea.style.background = '#fefef8';
        
        const file = e.dataTransfer.files[0];
        if(file && file.type.startsWith('image/')){
            fileInput.files = e.dataTransfer.files;
            previewImage(file);
        }
    });
    
    // Preview Image
    fileInput.addEventListener('change', (e) => {
        if(e.target.files[0]){
            previewImage(e.target.files[0]);
        }
    });
    
    function previewImage(file){
        const reader = new FileReader();
        reader.onload = function(e){
            previewImg.src = e.target.result;
            previewContainer.style.display = 'block';
            uploadArea.style.display = 'none';
            uploadBtn.disabled = false;
        }
        reader.readAsDataURL(file);
    }
    
    // Reset jika file diubah
    fileInput.addEventListener('click', () => {
        if(previewContainer.style.display === 'block'){
            previewContainer.style.display = 'none';
            uploadArea.style.display = 'block';
            uploadBtn.disabled = true;
        }
    });
</script>

</body>
</html>