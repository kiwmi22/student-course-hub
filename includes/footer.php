<!--
        FOOTER FILE
        This file closes the layout for every page.

        Why keep the footer in its own file?
        - It avoids repeating code
        - It keeps page files shorter
        - It makes site-wide updates easier
    -->
    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <!-- Footer site title -->
                <h2>Northgate University</h2>

                <!-- Short explanation of the project -->
                <p>Explore undergraduate and postgraduate degree programmes at Northgate University and register your interest today.</p>
                <p style="margin-top: 0.5rem; color: #a0aec0; font-size: 0.9rem;">
                    12 Academic Way, Manchester, M1 3GH, United Kingdom
                </p>
            </div>

            <div>
                <!-- Simple quick-links list -->
                <h2>Quick Links</h2>
                <ul class="footer-links">
                    <li><a href="<?php echo $depth; ?>pages/programmes.php">Browse Programmes</a></li>
                    <li><a href="<?php echo $depth; ?>pages/modules.php">Modules</a></li>
                    <li><a href="<?php echo $depth; ?>pages/staff.php">Meet the Staff</a></li>
                    <li><a href="<?php echo $depth; ?>pages/interest-form.php">Register Interest</a></li>
                    <li><a href="<?php echo $depth; ?>admin/login.php">Administrator Login</a></li>
                </ul>
            </div>
        </div>

        <div style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 2rem; padding-top: 1rem; text-align: center;">
            <p style="color: #a0aec0; font-size: 0.85rem; margin: 0;">
                &copy; <?php echo date('Y'); ?> Northgate University. All rights reserved.
            </p>
        </div>
    </footer>
</body>
</html>