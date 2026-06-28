<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ối! Trang không tìm thấy | Lỗi 403</title>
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


    }
</style>

<body>
    <section class="wrapper">
        <div class="container">
            <h1 class="title_404">403</h1>

            <img src="{{ asset('https://i.pinimg.com/736x/ea/57/33/ea573337318ac9220a49a81618f62782.jpg') }}"
                alt="Hình ảnh lỗi 403 hoạt hình" class="error-image">

            <div class="error-message">Oops! Bạn không có quyền truy cập</div>

            <p class="error-description">
                Trang này tồn tại, nhưng bạn không được phép truy cập vào nội dung này.
                Vui lòng quay lại trang chủ hoặc đăng nhập bằng tài khoản có quyền phù hợp.
            </p>

        </div>
    </section>
</body>

</html>
