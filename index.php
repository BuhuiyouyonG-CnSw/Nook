<html>
    <head>
        <meta charset="utf-8">
        <title>PHP内嵌测试</title>
    </head>
</html>
<?php
echo'nginx配置正确！</p>';

$host = '127.0.0.1';   // 尝试用 127.0.0.1 而不是 localhost
$user = 'root';
$pass = 'root';
$conn = mysqli_connect($host, $user, $pass);
if (!$conn) {
    die('MySQL连接失败：' . mysqli_connect_error());
}
$a='abc123';
$b='123abc';
$a=(float)$a;
echo 'MySQL连接成功！';
mysqli_close($conn);
echo '<hr/> PHP版本为',PHP_VERSION ;
echo'</p>文件地址为',__DIR__,',但实际可访问的文件夹只有',__DIR__,'<hr/>';
echo '<h3>判断数据类型</h3></p>';
echo '变量a为',var_dump(is_int($a)),'</p>变量b为',var_dump(is_string($b)), '</p><hr/>';
echo gettype($a);
echo '<a href="https://buhy.top/">测试跳转</a>';
