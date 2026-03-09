# SIDO Management System - Folder Structure

Huu ni muundo mpya wa mfumo uliopangwa kwa kuzingatia usalama na urahisi wa matengenezo.

## Muundo wa Folders

- `/admin/` : Kurasa maalum za usimamizi wa mfumo (User Management).
- `/assets/` : Files za muonekano (CSS, JavaScript, na Images).
  - `css/` : Mitindo ya muonekano (mfano: `style.css`).
  - `js/` : Logic za upande wa mteja (JavaScript).
  - `img/` : Picha na icons za mfumo.
- `/config/` : Configuration za mfumo na database. (Imelindwa na `.htaccess`).
- `/core/` : Logic kuu za mfumo (Authentication, Functions). (Imelindwa na `.htaccess`).
- `/includes/` : Vipande vya kurasa vinavyojirudia (Header, Footer, Sidebar).
- `/modules/` : Moduli kuu za mfumo kulingana na idara.
  - `entrepreneurs/` : Usimamizi wa wajasiriamali.
  - `loans/` : Usimamizi wa mikopo na marejesho.
  - `trainings/` : Mafunzo na uwezo wa kiufundi.
  - `market/` : Soko la bidhaa (Marketplace).
  - `incubation/` : Usimamizi wa kukuza biashara.
- `/uploads/` : Folder la kuhifadhia nyaraka zilizopandishwa. (Script execution imezuiwa kwa usalama).

## Usalama (Security Measures)

1.  **Protective .htaccess**: Tumeongeza files za `.htaccess` kwenye folders nyeti (`config`, `core`, `includes`) kuzuia watu kufungua files hizo moja kwa moja kupitia browser.
2.  **Script Blocking**: Kwenye folder la `uploads`, tumezuia uwezo wa ku-run scripts za PHP ili kuzuia mashambulizi ya kihalifu.
3.  **Directory Listing Disabled**: Tumezuia uwezo wa mtu kuona orodha ya files zilizopo ndani ya folders zetu (Indexes disabled).
4.  **External Assets**: Tumetenganisha kodi za CSS kutoka kwenye HTML ili kufanya mfumo kuwa mwepesi na rahisi kufanyia marekebisho.

## Jinsi ya Kuendeleza

- Ukihitaji kubadilisha muonekano, nenda kwenye `/assets/css/style.css`.
- Ukihitaji kubadilisha taarifa za database, nenda kwenye `/config/db.php`.
- Ukihitaji kubadilisha logic za login au ruhusa, nenda kwenye `/core/auth.php`.
