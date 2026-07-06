            </main>

            <!-- Footer -->
            <footer style="padding: 1rem 1.5rem; border-top: 1px solid var(--slate-100); background-color: var(--white); margin-top: auto;">
                <p style="font-size: 0.75rem; color: var(--slate-400); text-align: center;">&copy; <?= date('Y') ?> <?= htmlspecialchars($app_name) ?>. Employee Attendance & Leave Management System. All rights reserved.</p>
            </footer>
        </div>
    </div>

    <!-- Mobile sidebar overlay -->
    <div id="sidebar-overlay" class="modal-overlay" onclick="document.getElementById('sidebar').classList.remove('active'); this.classList.remove('active');"></div>

    <script>
        // Live clock
        function updateClock() {
            const now = new Date();
            const time = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            const el = document.getElementById('live-clock');
            if (el) el.textContent = time;
        }
        updateClock();
        setInterval(updateClock, 1000);

        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }

        // Auto-dismiss flash messages
        setTimeout(() => {
            document.querySelectorAll('.flash-message').forEach(el => {
                el.style.transition = 'opacity 0.5s ease';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500);
            });
        }, 5000);
    </script>

    <?= $scripts ?? '' ?>
</body>
</html>
