<?php
    function loadData($cookiename, &$data){
        if(isset($_COOKIE[$cookiename])){  //neu cookie da khoi tao thi load du lieu tu cookie
            $data = unserialize($_COOKIE[$cookiename]);
        }else { // neu cookie chua khoi tao thi tao cookie tu $data
           setcookie($cookiename, serialize($data), time() +3600);
        }
    }
    function addData ($cookiename, &$data, $hoten, $hinhanh, $mota){
        if(isset($_COOKIE[$cookiename])){
            /*Neu cookie da khoi tao, thi:
            *(1) Load du lieu tu cookie len $data,
            *(2) Them du lieu moi vao $data
            *(3) Luu $data tro lai cookie
            */
            $data = unserialize($_COOKIE[$cookiename]);
            $data[$hoten] = array($hoten, $hinhanh, $mota);
            setcookie($cookiename, serialize($data), time() +3600);
        }else{
            /*Neu cookie chua khoi tao,thi:
            *(1) Them du lieu vao $data
            *(2) Lu $data vao cookie
            */
            $data[$hoten] = array($hoten, $hinhanh, $mota);
            setcookie($cookiename, serialize($data), time() +3600);
        }
    }
?>