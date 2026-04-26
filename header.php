<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?>Энциклопедия по информатике</title>
  <link rel="stylesheet" href="css/style.css">
  <?php if (isset($current_page) && $current_page === 'search'): ?>
    <link rel="stylesheet" href="css/search.css">
  <?php endif; ?>
</head>
<body>
  <header class="site-header">
    <div class="container">
      <a href="index.php" class="logo">
        <span class="logo-icon">&#9638;</span>
        <span>ИнфоСтуди — Энциклопедия</span>
      </a>
      <nav class="nav-buttons">
        <a href="index.php" class="nav-btn <?php echo (!isset($current_page) || $current_page === 'home') ? 'active' : ''; ?>">Главная</a>
        <a href="osnovy.php" class="nav-btn <?php echo (isset($current_page) && $current_page === 'osnovy') ? 'active' : ''; ?>">Основы</a>
        <a href="algoritmy.php" class="nav-btn <?php echo (isset($current_page) && $current_page === 'algoritmy') ? 'active' : ''; ?>">Алгоритмы</a>
        <a href="programmirovanie.php" class="nav-btn <?php echo (isset($current_page) && $current_page === 'programmirovanie') ? 'active' : ''; ?>">Программирование</a>
        <a href="seti.php" class="nav-btn <?php echo (isset($current_page) && $current_page === 'seti') ? 'active' : ''; ?>">Сети</a>
        <a href="apparat.php" class="nav-btn <?php echo (isset($current_page) && $current_page === 'apparat') ? 'active' : ''; ?>">Аппаратура</a>
        <a href="bezopasnost.php" class="nav-btn <?php echo (isset($current_page) && $current_page === 'bezopasnost') ? 'active' : ''; ?>">Безопасность</a>
        <a href="search.php" class="nav-btn <?php echo (isset($current_page) && $current_page === 'search') ? 'active' : ''; ?>">Поиск</a>
      </nav>
    </div>
  </header>
  <main class="main-content">
