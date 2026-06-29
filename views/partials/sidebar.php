<?php
$role    = current_role();
$curPage = get_param('page', 'dashboard');

/**
 * Helper: renders a nav-link with active class
 */
function nav_link(string $page, string $icon, string $label, string $curPage): void {
    $active = ($curPage === $page) ? 'active' : '';
    echo "<li class=\"nav-item\">
            <a class=\"nav-link {$active}\" href=\"" . url($page) . "\">
              <i class=\"bi bi-{$icon} me-2\"></i>{$label}
            </a>
          </li>";
}
?>

<!-- Sidebar -->
<nav id="sidebar" class="sidebar d-flex flex-column">

    <!-- Brand -->
    <div class="sidebar-brand">
        <i class="bi bi-headset me-2 fs-5"></i>
        <span>IT Helpdesk</span>
    </div>

    <!-- Role badge -->
    <div class="px-3 pb-3">
        <span class="badge bg-light text-dark text-capitalize w-100 py-1">
            <i class="bi bi-person-badge me-1"></i><?= e($role) ?>
        </span>
    </div>

    <ul class="nav flex-column px-2 flex-grow-1">

        <!-- ── Common ─────────────────── -->
        <?php nav_link('dashboard', 'speedometer2', 'Dashboard', $curPage); ?>

        <?php if ($role === 'user'): ?>
        <!-- ── User Menu ──────────────── -->
        <li class="nav-section-label">Tickets</li>
        <?php nav_link('ticket_create', 'plus-circle',    'Create Ticket',  $curPage); ?>
        <?php nav_link('tickets',       'ticket-detailed','My Tickets',     $curPage); ?>

        <?php elseif ($role === 'agent'): ?>
        <!-- ── Agent Menu ─────────────── -->
        <li class="nav-section-label">Tickets</li>
        <?php nav_link('tickets', 'ticket-detailed', 'Assigned Tickets', $curPage); ?>

        <?php elseif ($role === 'admin'): ?>
        <!-- ── Admin Menu ─────────────── -->
        <li class="nav-section-label">Tickets</li>
        <?php nav_link('tickets',       'ticket-detailed', 'All Tickets',     $curPage); ?>
        <?php nav_link('ticket_assign', 'person-check',    'Assign Tickets',  $curPage); ?>

        <li class="nav-section-label">Admin</li>
        <?php nav_link('admin_users',       'people',     'Users',          $curPage); ?>
        <?php nav_link('admin_agents',      'headset',    'Agents',         $curPage); ?>
        <?php nav_link('admin_departments', 'building',   'Departments',    $curPage); ?>
        <?php nav_link('admin_categories',  'tags',       'Categories',     $curPage); ?>
        <?php nav_link('admin_priorities',  'flag',       'Priorities',     $curPage); ?>
        <?php nav_link('admin_statuses',    'circle',     'Statuses',       $curPage); ?>

        <li class="nav-section-label">Reports</li>
        <?php nav_link('reports',           'bar-chart',  'Overview',       $curPage); ?>
        <?php nav_link('report_agent',      'person-lines-fill','Agent Report',$curPage); ?>
        <?php nav_link('report_department', 'building',   'Dept Report',    $curPage); ?>
        <?php nav_link('report_sla',        'clock-history','SLA Report',   $curPage); ?>
        <?php nav_link('report_monthly',    'calendar3',  'Monthly Report', $curPage); ?>

        <li class="nav-section-label">System</li>
        <?php nav_link('admin_audit_logs',  'journal-text','Audit Logs',    $curPage); ?>
        <?php nav_link('admin_login_logs',  'shield-lock', 'Login Logs',    $curPage); ?>
        <?php nav_link('admin_settings',    'gear',        'Settings',      $curPage); ?>
        <?php endif; ?>

    </ul>

    <!-- Footer links -->
    <ul class="nav flex-column px-2 pb-3 border-top mt-auto pt-2">
        <?php nav_link('profile',         'person-circle', 'Profile',         $curPage); ?>
        <?php nav_link('change_password', 'key',           'Change Password', $curPage); ?>
        <li class="nav-item">
            <a class="nav-link text-danger" href="<?= url('logout') ?>">
                <i class="bi bi-box-arrow-left me-2"></i>Logout
            </a>
        </li>
    </ul>
</nav>
