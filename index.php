<!DOCTYPE html>
<html lang="zh-CN">

<!-- Head -->
<head>
    <meta charset="utf-8" />
    <title>唯蟹 Team - We Quest On and On</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="5;url=https://doc.horatio.cn">
    <meta name="description" content="We Quest On and On">
    <meta name="keywords" content="唯蟹Team, Xies' Group, Blog233, HoratioWeb, lujing, jack">
    <!-- favicon -->
    <link rel="icon" href="https://www.wxies.cn/favicon.ico" sizes="32x32">
    <link rel="icon" type="image/svg+xml" href="https://www.wxies.cn/icon.svg">
    <link rel="apple-touch-icon" href="https://www.wxies.cn/apple-touch-icon.png">
    <style>
      body,
      html {
        height: 100%;
        margin: 0;
        padding: 0;
      }

      body {
        background-color: #fff;
      }

      .error-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        height: 100vh;
        text-align: center;
      }

      .error-logo {
        width: 96px;
        height: 96px;
        margin-bottom: 20px;
        /* Apple 图标投影（96px → lg 档）：纯黑、offset≈1%、blur≈4–6%、alpha 30% */
        filter: drop-shadow(0 2px 6px rgb(0 0 0 / 0.3));
      }

      .error-message {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 20px;
      }

      .home-link {
        color: #007bff;
        text-decoration: none;
      }
    </style>
</head>

<body>
  <!-- Logo -->
  <div class="error-container">
    <img class="error-logo" src="https://www.wxies.cn/icon.svg" alt="唯蟹 Team">
    <div class="error-message">
      <p>WXies API</p>
      <p>将在 <span id="countdown">5</span> 秒后自动跳转到API文档</p>
      <p>如果没有自动跳转，请点击<a href="https://doc.horatio.cn" class="home-link">这里</a>。</p>
    </div>
  </div>

  <script>
    const countdownElement = document.getElementById('countdown');
    let countdown = 5;

    function updateCountdown() {
      countdownElement.textContent = countdown;
      countdown--;

      if (countdown < 0) {
        window.location.href = 'https://doc.horatio.cn';
      } else {
        setTimeout(updateCountdown, 1000);
      }
    }

    document.addEventListener('DOMContentLoaded', updateCountdown);
  </script>
</body>

</html>
