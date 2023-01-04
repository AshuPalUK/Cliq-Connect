<!DOCTYPE html>
<html>

<head>
    <title>CliQ connection - Report mail</title>
</head>

<body>
    <p>Hello,</p>
    <p>
        User <b> {{ $data['from_user_name'] }} </b> has reported to user <b> {{ $data['to_user_name'] }} </b> as objectionable or abuse content which is passed in application. could you please investigate more on it and take such action related it.

        <br><br>

        For more details, Please login into web admin panel and you can review more by click Report User Menu.
    </p>

</body>

</html>