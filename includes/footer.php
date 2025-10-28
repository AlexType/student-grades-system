    </div> <!-- Закрытие контейнера -->

    <?php 
    // Определяем базлены  путь если не определён
    if (!isset($basePath)) {
        $basePath = '/student-grades-system';
    }
    ?>

    <footer class="modern-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-info">
                    <i class="bi bi-mortarboard"></i>
                    <div>
                        <strong>Система Учета Успеваемости</strong>
                        <div style="font-size: 0.85rem; opacity: 0.9;">
                            &copy; <?php echo date('Y'); ?> Все права защищены
                        </div>
                    </div>
                </div>
                <div class="footer-links">
                    <?php if (isLoggedIn()): ?>
                        <a href="<?php echo $basePath; ?>/admin/about.php"><i class="bi bi-info-circle"></i> О системе</a>
                        <a href="<?php echo $basePath; ?>/admin/settings.php"><i class="bi bi-gear"></i> Настройки</a>
                        <a href="<?php echo $basePath; ?>/admin/profile.php"><i class="bi bi-person"></i> Профиль</a>
                    <?php else: ?>
                        <a href="#"><i class="bi bi-info-circle"></i> О системе</a>
                        <a href="#"><i class="bi bi-headset"></i> Поддержка</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo $basePath; ?>/js/main.js"></script>
</body>
</html>

