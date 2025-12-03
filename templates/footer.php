        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-4 mt-5" style="position: fixed; bottom: 0; left: 0; right: 0; background: #ffffff; box-shadow: 0 -1px 3px 0 rgba(0, 0, 0, 0.1); border-top: 1px solid var(--border-color);">
        <div class="container">
            <p class="mb-0" style="color: var(--text-secondary);">
                <i class="bi bi-shop"></i> 
                Hệ Thống Quản Lý Sản Phẩm &copy; <?php echo date('Y'); ?>
            </p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
        
        // Add smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>

