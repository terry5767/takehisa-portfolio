document.addEventListener('DOMContentLoaded', () => {
    const hamburger = document.getElementById('hamburger');
    const nav = document.getElementById('global-nav');
    const mql = window.matchMedia( '(min-width: 959px)' );
    const isDesktop = () => mql.matches;

    // ナビゲーションメニューを押すとメニューが開き、アイコンが×に変形
    if (hamburger && nav) {
        hamburger.addEventListener('click', () => {
        if ( isDesktop() ) return;
        nav.classList.toggle('open');
        hamburger.classList.toggle('open');
        document.body.style.overflow = nav.classList.contains('open') ? 'hidden' : ''; 
        // overflow: ''; ''がデフォルトらしい!!メニューが開いているときはスクロールさせない。
        });
    }

    // ナビゲーションメニューを押すとメニューを閉じ、アイコンが三本線に戻る
    if ( nav ) {
        nav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                if ( !isDesktop() && hamburger ) {
                    hamburger.classList.remove('open');
                    nav.classList.remove('open');
                    document.body.style.overflow = '';
                }
            });
        });
    }

    // 画面幅が切り替わったら状態をリセット
    mql.addEventListener( 'change', () => {
        if ( isDesktop() ) {
            nav?.classList.remove('open'); // 「?」は「if (nav) {...}」と等価!!
            hamburger?.classList.remove('open');
            document.body.style.overflow = '';
        }
    });


    // ナビゲーションメニューを押した時のスクロール
    const headerHeight = document.querySelector('.header').offsetHeight;

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
        const targetId = this.getAttribute('href');
        const targetElement = document.querySelector(targetId);

        // getBoundingClientRect().topは現在のスクロール位置からターゲットのboxの相対位置を示す。
        const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset;
        let scrollOffset = targetPosition; // 保険でtargetPositionを代入しておく

        if (targetElement) {
            e.preventDefault();

            // ID別に調整（必要な分だけ追加）
            switch (targetId) {
                case '#home':
                    scrollOffset = 0; // 変更なし
                    break;

                case '#business-hours':
                    scrollOffset = targetPosition - 120;
                    break;

                case '#services':
                    scrollOffset = targetPosition - 170;
                    break;

                case '#access':
                    scrollOffset = targetPosition - 80;
                    break;

                case '#contact':
                    scrollOffset = targetPosition - 80;
                    break;
        }

        window.scrollTo({
          top: scrollOffset,
          behavior: 'smooth'
        });
      }
    });
  });
});
