<ul class="main">
    <?php
    $class = $this->router->fetch_class();
    $kd_grup_menu = "";
    $parent = "";
    $q = $this->db->query("select distinct(hr_menu.kd_grup_menu), hr_grup_menu.nama_grup_menu, hr_menu.kd_menu,hr_menu.menu_level, hr_menu.kd_parent, hr_menu.nama_menu, hr_menu.menu_urutan, hr_menu.url, q1.nama_menu as nama_parent, q1.menu_urutan as urutan from hr_menu left join hr_user_akses on hr_user_akses.kd_menu = hr_menu.kd_menu left join hr_grup_menu on hr_menu.kd_grup_menu = hr_grup_menu.kd_grup_menu LEFT JOIN (SELECT kd_menu, nama_menu, menu_urutan FROM hr_menu) as q1 ON hr_menu.kd_parent = q1.kd_menu where hr_user_akses.userid = 7111 and hr_user_akses.is_view = 'y' and url != '' order by hr_menu.kd_grup_menu, q1.menu_urutan, q1.nama_menu , hr_menu.menu_urutan ASC");
    if ($q->num_rows() > 0) {
        foreach ($q->result() as $row) {
            if ($row->nama_menu == 'E-learning') {
                $url = 'http://' . getenv('HTTP_HOST') . '/' . $row->url;
            } else {
                $url = base_url() . $row->url;
            }

            $kd_menu = $row->kd_menu;
            $id_child = $row->kd_parent;
            $myurl = $row->url;
            if ($kd_grup_menu != $row->kd_grup_menu) {
                if (!empty($kd_grup_menu))
                    echo "</ul>";
                $kd_grup_menu = $row->kd_grup_menu;
                echo"<li class='navAct'><a href='#'><i class='icon-home'></i>";
                echo "&nbsp" . $row->nama_grup_menu . "</a>";
                echo "<ul class='sub_main'>";
            }
            if ($row->nama_menu != 'Executive View') {
                if ($parent != $row->nama_parent && !empty($row->nama_parent)) {
                    echo"<li><a style='color:#0072c6;'><b>&nbsp;$row->nama_parent</b></a></li>";
                    $parent = $row->nama_parent;
                }
                if ($parent == $row->nama_parent) {
                    echo "<li><a style='margin-left:15px;' href='" . $url . "'  onClick = 'return getMenu($row->kd_menu)'> &nbsp;&nbsp;$row->nama_menu</a></li>";
                } else if (empty($row->nama_parent)) {
                    echo"<li><a href=" . $url . " onClick = 'return getMenu($row->kd_menu)'> &nbsp;&nbsp;$row->nama_menu</a></li>";
                }
            } else {
                echo"</ul></li>";
                echo"<li class='navAct'><a  href=" . $url . " onClick = 'return getMenu($row->kd_menu)'  onClick='return excutive_view()'  id='current'><i class='icon-signal'></i>";
                echo "&nbsp" . $row->nama_menu . "</a></li>";
                echo "<ul class='sub_main'>";
            }
        }
    }
    ?>
</ul>