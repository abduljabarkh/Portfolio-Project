<?php 
include 'db.php'; 

if (isset($conn) && $conn) {
    $user_query = mysqli_query($conn, "SELECT * FROM user_info WHERE id=1");
    $user = mysqli_fetch_assoc($user_query);
    $projects_query = mysqli_query($conn, "SELECT * FROM projects");
} else {
    $user = [
        'name' => 'عبدالجبار', 
        'bio' => 'أنا عبدالجبار، طالب هندسة برمجيات طموح بجامعة حائل. أمتلك شغفاً كبيراً بتطوير تطبيقات الويب وحل المشكلات البرمجية. أسعى دائماً لتعلم أحدث التقنيات لبناء مواقع تفاعلية تخدم المستخدمين بشكل فعال وتلبي احتياجات السوق البرمجي.', 
        'skills' => 'PHP, MySQL, HTML5, CSS3, JavaScript'
    ];
    $projects_query = false;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معرض أعمالي | <?php echo $user['name']; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <div class="logo">Portfolio</div>
        
        <!-- أيقونة القائمة للجوال -->
        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>

        <ul class="nav-links">
            <li><a href="#home">الرئيسية</a></li>
            <li><a href="#about">عني</a></li>
            <li><a href="#skills">مهاراتي</a></li> 
            <li><a href="#projects">اعمالي </a></li>
        </ul>
        <button id="theme-btn">الوضع الليلي 🌓</button>
    </nav>

    <header id="home" class="hero-section">
        <h1>أهلاً بك، أنا <?php echo $user['name']; ?></h1>
        <p style="font-size: 1.25rem; opacity: 0.95;">طالب هندسة برمجيات بجامعة حائل</p>
    </header>

    <section id="about" class="section">
        <h2 class="section-title">عني</h2>
        <div class="about-text">
            <p><?php echo $user['bio']; ?></p>
        </div>
    </section>

    <section id="skills" class="section" style="background-color: var(--bg-alt);">
        <h2 class="section-title">مهاراتي</h2>
        <div class="skills-grid">
            <?php 
            $skills_array = explode(',', $user['skills']);
            foreach($skills_array as $skill) {
                if(!empty(trim($skill))) {
                    echo "<div class='skill-card'>" . trim($skill) . "</div>";
                }
            }
            ?>
        </div>
    </section>

    <section id="projects" class="section">
        <h2 class="section-title">اعمالي </h2>
        <div class="project-grid">
            <?php 
            if ($projects_query && mysqli_num_rows($projects_query) > 0):
                while($project = mysqli_fetch_assoc($projects_query)): ?>
                    <div class="project-card">
                        <h3><?php echo $project['title']; ?></h3>
                        <p><?php echo $project['description']; ?></p>
                    </div>
                <?php endwhile; 
            else: ?>
                <div class="project-card">
                    <h3>نظام إدارة المهام</h3>
                    <p>تطبيق ويب بسيط يتيح للمستخدمين إضافة وحذف مهامهم اليومية وتنظيم وقتهم بفعالية.</p>
                </div>
                <div class="project-card">
                    <h3>قاعدة بيانات الطلاب</h3>
                    <p>مشروع لتنظيم سجلات الطلاب الأكاديمية باستخدام PHP و MySQL لضمان دقة البيانات.</p>
                </div>
                <div class="project-card">
                    <h3>موقع معرض أعمال</h3>
                    <p>هذا الموقع التفاعلي الذي يعرض المهارات والمشاريع مع ميزة الوضع الليلي المدمجة.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer>
        <p>حقوق النشر © 2026 - <?php echo $user['name']; ?></p>
    </footer>

    <script src="script.js"></script>
</body>
</html>