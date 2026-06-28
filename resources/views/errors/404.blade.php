<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ối! Trang không tìm thấy | Lỗi 404</title>
</head>
<style>
    body {
        margin: 0;
        padding: 0;
        background-color: #ffffff;
        font-family: 'Montserrat', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        overflow: hidden;
    }

    .wrapper {
        text-align: center;
        width: 100%;
        max-width: 600px;
        padding: 20px;
    }

    .container {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .title_404 {
        font-size: 150px;
        font-weight: 900;
        color: #2c3e50;
        margin: 0;
        line-height: 1;
        position: relative;
        text-shadow: 4px 4px 0px rgba(44, 62, 80, 0.1);
    }

    .error-image {
        width: 100%;
        max-width: 350px;
        height: auto;
        margin-top: 20px;
        margin-bottom: 30px;


    }

    .error-message {
        font-size: 24px;
        color: #34495e;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .error-description {
        font-size: 16px;
        color: #7f8c8d;
        margin-bottom: 40px;
        line-height: 1.6;
        max-width: 450px;
    }





    @media (max-width: 480px) {
        .title_404 {
            font-size: 100px;
        }

        .error-message {
            font-size: 20px;
        }

        .error-description {
            font-size: 14px;
        }

        .home-btn {
            padding: 12px 24px;
            font-size: 14px;
        }
    }
</style>

<body>
    <section class="wrapper">
        <div class="container">
            <h1 class="title_404">404</h1>

            <img src="{{ asset('https://i.pinimg.com/originals/2a/e6/ab/2ae6abf7d34b50677c4af372a6c9667e.gif') }}"
                alt="Hình ảnh lỗi 404 hoạt hình" class="error-image">

            <div class="error-message">Ối! Trang này đã biến mất</div>

            <p class="error-description">Có vẻ như con đường bạn đang đi đã bị cụt hoặc trang bạn tìm kiếm đã được di
                chuyển sang một hành tinh khác.</p>

        </div>
    </section>
</body>

</html>
