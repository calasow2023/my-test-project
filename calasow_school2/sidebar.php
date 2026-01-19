<?php
// Sidebar with submenus and active link detection
// Uses Bootstrap Icons already loaded in pages
$current = basename($_SERVER['PHP_SELF']);

function is_active($href) {
    global $current;
    return basename($href) === $current;
}

?>
<div class="sidebar">
    <h2 class="sidebar-title">Dashboard</h2>
    <ul class="nav-menu">
        <li><a href="index.php" class="<?php echo is_active('index.php') ? 'active' : ''; ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>

        <li class="has-sub <?php $regs = ['students.php','Teachers.php','Classes.php','branch.php','employee.php','Exams.php','subjects.php']; foreach($regs as $r){ if($current==$r){ echo 'open'; break; } } ?>">
            <a href="#" class="toggle"><i class="bi bi-pencil-square"></i> Registrations <i class="bi bi-chevron-down ms-auto"></i></a>
            <ul class="submenu">
                <li><a href="students.php" class="<?php echo is_active('students.php') ? 'active' : ''; ?>"><i class="bi bi-people"></i> Students</a></li>
                <li><a href="Teachers.php" class="<?php echo is_active('Teachers.php') ? 'active' : ''; ?>"><i class="bi bi-person-badge"></i> Teachers</a></li>
                <li><a href="Classes.php" class="<?php echo is_active('Classes.php') ? 'active' : ''; ?>"><i class="bi bi-building"></i> Classes</a></li>
                <li><a href="branch.php" class="<?php echo is_active('branch.php') ? 'active' : ''; ?>"><i class="bi bi-geo-alt"></i> Branches</a></li>
                <li><a href="employee.php" class="<?php echo is_active('employee.php') ? 'active' : ''; ?>"><i class="bi bi-person"></i> Employee</a></li>
                <li><a href="Exams.php" class="<?php echo is_active('Exams.php') ? 'active' : ''; ?>"><i class="bi bi-journal-text"></i> Exams</a></li>
                <li><a href="subjects.php" class="<?php echo is_active('subjects.php') ? 'active' : ''; ?>"><i class="bi bi-book"></i> Subjects</a></li>
            </ul>
        </li>

        <li class="has-sub <?php if(in_array($current,['std_payment.php','std_charge.php'])) echo 'open'; ?>">
            <a href="#" class="toggle"><i class="bi bi-currency-dollar"></i> Finance <i class="bi bi-chevron-down ms-auto"></i></a>
            <ul class="submenu">
                <li><a href="std_payment.php" class="<?php echo is_active('std_payment.php') ? 'active' : ''; ?>"><i class="bi bi-receipt"></i> Students Payment</a></li>
                <li><a href="std_charge.php" class="<?php echo is_active('std_charge.php') ? 'active' : ''; ?>"><i class="bi bi-wallet2"></i> Students Charge</a></li>
            </ul>
        </li>

        <li class="has-sub <?php $reps = ['student_rep.php','branch_report.php','employee_rep.php','std_payment_rep.php','std_charge_rep.php','class_rep.php','subjects_rep.php']; foreach($reps as $r){ if($current==$r){ echo 'open'; break; } } ?>">
            <a href="#" class="toggle"><i class="bi bi-bar-chart"></i> Reports <i class="bi bi-chevron-down ms-auto"></i></a>
            <ul class="submenu">
                <li><a href="student_rep.php" class="<?php echo is_active('student_rep.php') ? 'active' : ''; ?>"><i class="bi bi-file-earmark-text"></i> Students Report</a></li>
                <li><a href="class_rep.php" class="<?php echo is_active('class_rep.php') ? 'active' : ''; ?>"><i class="bi bi-file-earmark-text"></i> Classes Report</a></li>
                <li><a href="branch_report.php" class="<?php echo is_active('branch_report.php') ? 'active' : ''; ?>"><i class="bi bi-file-earmark-text"></i> Branch Report</a></li>
                <li><a href="employee_rep.php" class="<?php echo is_active('employee_rep.php') ? 'active' : ''; ?>"><i class="bi bi-file-earmark-text"></i> Employee Report</a></li>
                <li><a href="std_payment_rep.php" class="<?php echo is_active('std_payment_rep.php') ? 'active' : ''; ?>"><i class="bi bi-file-earmark-text"></i> Payment Report</a></li>
                <li><a href="std_charge_rep.php" class="<?php echo is_active('std_charge_rep.php') ? 'active' : ''; ?>"><i class="bi bi-file-earmark-text"></i> Charge Report</a></li>
                <li><a href="subjects_rep.php" class="<?php echo is_active('subjects_rep.php') ? 'active' : ''; ?>"><i class="bi bi-file-earmark-text"></i> Subjects Report</a></li>
            </ul>
        </li>

        <li><a href="employee.php" class="<?php echo is_active('employee.php') ? 'active' : ''; ?>"><i class="bi bi-people"></i> Employee</a></li>
        <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>
</div>

<script>
// Toggle submenu open/close and active link handling
document.addEventListener('DOMContentLoaded', function(){
    var toggles = document.querySelectorAll('.sidebar .toggle');
    toggles.forEach(function(t){
        t.addEventListener('click', function(e){
            e.preventDefault();
            var parent = t.parentElement;
            parent.classList.toggle('open');
        });
    });

    // Active link highlighting: when a link is clicked, remove active from others
    var links = document.querySelectorAll('.sidebar a');
    links.forEach(function(link){
        link.addEventListener('click', function(){
            links.forEach(function(l){ l.classList.remove('active'); });
            this.classList.add('active');
            // open parent if it's in submenu
            var p = this.closest('.has-sub');
            if(p) p.classList.add('open');
        });
    });
});
</script>