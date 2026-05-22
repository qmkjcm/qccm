<?php
// 轻图图 - 主页
// 当前年份动态生成，用于底部版权
$currentYear = date('Y');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="轻图图 - 轻量、简约的灵感图库，发现美好视觉体验。">
    <meta name="keywords" content="轻图图,美图,图库,灵感,摄影,壁纸">
    <meta name="author" content="轻图图">
    <title>轻图图 · 轻量灵感图库</title>
    <!-- 使用Font Awesome 6 (免费图标库) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- 使用Google Fonts提升字体质感 -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, sans-serif;
            background: #fefefe;
            color: #1e1e2f;
            line-height: 1.5;
            scroll-behavior: smooth;
        }

        /* 容器 */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* 头部样式 */
        .header {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 16px 0;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .logo a {
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #3b3b5c, #4a6fa5);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            text-decoration: none;
        }

        .logo span {
            font-size: 1.6rem;
            display: inline-block;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            font-weight: 500;
        }

        .nav-links a {
            text-decoration: none;
            color: #2c3e4e;
            transition: color 0.2s ease;
            font-size: 1rem;
        }

        .nav-links a:hover {
            color: #4f7aa6;
        }

        /* 英雄区 Hero */
        .hero {
            padding: 70px 0 50px;
            text-align: center;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(to right, #2a4365, #4a6fa5);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }

        .hero .tagline {
            font-size: 1.2rem;
            color: #4a5568;
            max-width: 600px;
            margin: 0 auto 28px;
        }

        .hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #2c3e50;
            color: white;
            padding: 12px 28px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.25s;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }

        .hero-btn i {
            font-size: 1rem;
        }

        .hero-btn:hover {
            background: #1e2f3f;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        /* 画廊区域 */
        .gallery {
            padding: 50px 0 70px;
        }

        .section-title {
            text-align: center;
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 40px;
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .section-title:after {
            content: '';
            display: block;
            width: 70px;
            height: 3px;
            background: #4a6fa5;
            margin: 12px auto 0;
            border-radius: 4px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .card {
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 24px -12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 36px -14px rgba(0, 0, 0, 0.15);
        }

        .card-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            transition: transform 0.4s;
        }

        .card:hover .card-img {
            transform: scale(1.02);
        }

        .card-content {
            padding: 20px 18px 22px;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1e293b;
        }

        .card-desc {
            color: #5b6e8c;
            font-size: 0.9rem;
            margin-bottom: 16px;
            line-height: 1.4;
        }

        .card-link {
            font-weight: 500;
            color: #4a6fa5;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.9rem;
            transition: gap 0.2s;
        }

        .card-link i {
            font-size: 0.8rem;
        }

        .card-link:hover {
            gap: 10px;
            color: #2c3e50;
        }

        /* 底部区域 */
        .footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 32px 0 28px;
            text-align: center;
            font-size: 0.85rem;
            color: #4b5563;
        }

        .footer a {
            color: #2d4a6e;
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer a:hover {
            color: #1e2f3f;
            text-decoration: underline;
        }

        .footer .beian {
            margin: 12px 0 6px;
        }

        .footer .copyright {
            margin-top: 12px;
            font-size: 0.8rem;
            opacity: 0.7;
        }

        /* 响应式细节 */
        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }
            .hero h1 {
                font-size: 2.2rem;
            }
            .hero {
                padding: 50px 0 30px;
            }
            .hero .tagline {
                font-size: 1rem;
                padding: 0 10px;
            }
            .section-title {
                font-size: 1.7rem;
            }
            .header-inner {
                flex-direction: column;
                align-items: center;
            }
            .nav-links {
                gap: 24px;
            }
            .grid {
                gap: 20px;
            }
            .card-content {
                padding: 16px;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 1.8rem;
            }
            .hero-btn {
                padding: 10px 22px;
            }
            .nav-links {
                gap: 18px;
                font-size: 0.9rem;
            }
        }

        /* 辅助滚动 */
        html {
            scroll-padding-top: 80px;
        }
    </style>
</head>
<body>

<header class="header">
    <div class="container header-inner">
        <div class="logo">
            <a href="#"><i class="fas fa-camera-retro" style="margin-right: 6px; background: none; color: #4a6fa5;"></i> 轻图图</a>
        </div>
        <div class="nav-links">
            <a href="#home">首页</a>
            <a href="#gallery">灵感库</a>
            <a href="#about">关于</a>
        </div>
    </div>
</header>

<main>
    <!-- Hero 部分 -->
    <section id="home">
        <div class="container hero">
            <h1>轻图图 · 轻量视觉集</h1>
            <div class="tagline">
                干净 · 简约 · 每张图都是一次灵感呼吸<br>
                发现高清美图，适配所有设备，纯粹浏览体验。
            </div>
            <a href="#gallery" class="hero-btn">
                探索图集 <i class="fas fa-arrow-down"></i>
            </a>
        </div>
    </section>

    <!-- 画廊网格：展现 “轻图图” 精选图片 -->
    <section id="gallery" class="gallery">
        <div class="container">
            <h2 class="section-title">今日轻选</h2>
            <div class="grid">
                <!-- 卡片 1 - 使用免费图库 picsum 高质量占位图片 -->
                <div class="card">
                    <img class="card-img" src="https://picsum.photos/id/104/400/280" alt="湖面宁静风景" loading="lazy">
                    <div class="card-content">
                        <h3 class="card-title">静谧湖畔</h3>
                        <p class="card-desc">水光潋滟，自然调色板，适合做壁纸或灵感素材。</p>
                        <a href="#" class="card-link">欣赏大图 <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
                <!-- 卡片 2 -->
                <div class="card">
                    <img class="card-img" src="https://picsum.photos/id/15/400/280" alt="山林落叶" loading="lazy">
                    <div class="card-content">
                        <h3 class="card-title">秋日林径</h3>
                        <p class="card-desc">柔和光影，静谧山林，感受季节的诗意。</p>
                        <a href="#" class="card-link">欣赏大图 <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
                <!-- 卡片 3 -->
                <div class="card">
                   <img class="card-img" src="https://picsum.photos/id/20/400/280" alt="咖啡与工作台" loading="lazy">
                    <div class="card-content">
                        <h3 class="card-title">生活瞬间</h3>
                        <p class="card-desc">简洁桌面与咖啡香气，记录日常温暖。</p>
                        <a href="#" class="card-link">欣赏大图 <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
                <!-- 卡片 4 -->
                <div class="card">
                    <img class="card-img" src="https://picsum.photos/id/169/400/280" alt="日落海滩" loading="lazy">
                    <div class="card-content">
                        <h3 class="card-title">暮色海岸</h3>
                        <p class="card-desc">夕阳洒满沙滩，金色时刻治愈心灵。</p>
                        <a href="#" class="card-link">欣赏大图 <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
                <!-- 卡片 5 增加更多样 -->
                <div class="card">
                    <img class="card-img" src="https://picsum.photos/id/42/400/280" alt="钢琴黑白键" loading="lazy">
                    <div class="card-content">
                        <h3 class="card-title">琴键乐章</h3>
                        <p class="card-desc">音乐与光影的碰撞，极简艺术感。</p>
                        <a href="#" class="card-link">欣赏大图 <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
                <!-- 卡片 6 -->
                <div class="card">
                    <img class="card-img" src="https://picsum.photos/id/91/400/280" alt="夜晚灯光" loading="lazy">
                    <div class="card-content">
                        <h3 class="card-title">霓虹夜色</h3>
                        <p class="card-desc">城市暗光中的色彩，现代感十足。</p>
                        <a href="#" class="card-link">欣赏大图 <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 关于/轻理念 简短文段 -->
    <section id="about" style="padding-bottom: 30px;">
        <div class="container" style="text-align: center; max-width: 800px;">
            <h2 class="section-title" style="margin-bottom: 20px;">轻 · 理念</h2>
            <p style="color: #334155; font-size: 1.05rem; margin-bottom: 24px;">
                「轻图图」致力于打造轻量、优雅的视觉共享空间。每一张图都轻盈加载，每一处设计都适配你的设备。
                不论手机或电脑，都能获得沉浸式美感体验。
            </p>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container">
        <div class="beian">
            <a href="https://beian.miit.gov.cn/" target="_blank" rel="noopener noreferrer">
                <i class="fas fa-shield-alt"></i> 宁ICP备2024002935号-2
            </a>
        </div>
        <div class="copyright">
            &copy; <?php echo $currentYear; ?> 轻图图 LightGallery | 简约 · 灵感 · 无负担
        </div>
    </div>
</footer>

<!-- 平滑滚动以及简单锚点优化（无需额外库） -->
<script>
    (function() {
        // 让导航链接平滑滚动到锚点
        const links = document.querySelectorAll('a[href^="#"]');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === "#" || targetId === "") return;
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    e.preventDefault();
                    targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    })();
</script>
</body>
</html>
