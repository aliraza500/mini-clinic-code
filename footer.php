<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniClinic Footer</title>

    <style>
        .footer-clinic{
            margin-top: 163px;
        }

        .social-icon{
            transition: 0.3s;
        }

        .social-icon:hover{
            color: #0dcaf0 !important;
            transform: scale(1.2);
        }
    </style>
</head>
<body>

<footer class="footer footer-clinic bg-dark text-light pt-4 pb-3">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                <h5 class="text-uppercase fw-bold text-primary mb-1">MiniClinic System</h5>
                <p class="text-muted small mb-0">
                    Efficient Patient & OPD Management System.
                </p>
            </div>

            <div class="col-md-4 text-center mb-3 mb-md-0">
                <p class="text-uppercase fw-bold text-light small mb-2">Connect With Us</p>

                <a href="https://facebook.com" target="_blank" class="social-icon text-light me-3">
                    <i class="fa fa-facebook-official fa-lg"></i>
                </a>

                <a href="https://youtube.com" target="_blank" class="social-icon text-light me-3">
                    <i class="fa fa-youtube-play fa-lg"></i>
                </a>

                <a href="https://whatsapp.com" target="_blank" class="social-icon text-light">
                    <i class="fa fa-whatsapp fa-lg"></i>
                </a>
            </div>

            <div class="col-md-4 text-center text-md-end">
                <p class="mb-1 text-muted small">
                    &copy; <?php echo date('Y'); ?> MiniClinic. All rights reserved.
                </p>
                <span class="badge bg-success">System Status: Online</span>
            </div>

        </div>

        <hr class="border-secondary">

        <div class="text-center text-muted small">
            Developed for Professional Healthcare Management.
        </div>
    </div>
</footer>

</body>
</html>