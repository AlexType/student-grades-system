    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php 
        $path = dirname($_SERVER['PHP_SELF']);
        if (strpos($path, '/admin') !== false || strpos($path, '/teacher') !== false || strpos($path, '/student') !== false || strpos($path, '/reports') !== false) {
            echo '../js/main.js';
        } else {
            echo 'js/main.js';
        }
    ?>"></script>
</body>
</html>
