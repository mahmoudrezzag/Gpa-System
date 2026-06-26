</div><!-- /.container-fluid -->

<footer class="text-center text-muted py-3 mt-4 border-top small">
    &copy; <?= date('Y') ?> Academic GPA Management System &mdash; Web Development Lab 3
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<?php if (!empty($extraScripts)): ?>
    <?php foreach ($extraScripts as $src): ?>
        <script src="<?= e($src) ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>