<?php
/**
 * Template Name: すべての記事（AI実験室）
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$archive_query = new WP_Query( array(
    'post_type'              => 'post',
    'post_status'            => 'publish',
    'has_password'           => false,
    'posts_per_page'         => -1,
    'orderby'                => array( 'date' => 'DESC', 'ID' => 'DESC' ),
    'ignore_sticky_posts'    => true,
    'no_found_rows'          => true,
    'update_post_meta_cache' => false,
    'update_post_term_cache' => false,
) );

$months = array();
foreach ( $archive_query->posts as $article ) {
    $key = get_the_date( 'Y-m', $article );
    $months[ $key ][] = $article;
}

add_action( 'wp_head', static function () {
    ?>
    <style id="daifuk-article-archive-css">
      .daifuk-archive{width:min(100%, 56rem);margin:0 auto;padding:clamp(1.25rem, 5vw, 4rem) clamp(1rem, 4vw, 2rem);box-sizing:border-box;color:#111827}
      .daifuk-archive .archive-kicker{margin:0 0 .5rem;color:#526784;font-size:.78rem;letter-spacing:.15em}
      .daifuk-archive h1{margin:0 0 .85rem;font-size:clamp(1.8rem, 4vw, 2.75rem);line-height:1.3}
      .daifuk-archive .archive-intro{margin:0 0 .5rem;line-height:1.8}
      .daifuk-archive .archive-total{margin:0 0 1.75rem;color:#526784;font-size:.9rem}
      .daifuk-archive .archive-month{margin:0 0 .75rem;border:1px solid #d7e0ee;border-radius:.7rem;background:#fff}
      .daifuk-archive .archive-month summary{list-style:none;cursor:pointer;display:flex;align-items:center;gap:.65rem;min-height:48px;padding:.75rem 1rem;font-weight:700;background:#f5f8fc;border-radius:inherit}
      .daifuk-archive .archive-month summary::-webkit-details-marker{display:none}
      .daifuk-archive .archive-month summary::before{content:"";width:.48rem;height:.48rem;flex:none;border:solid #2456a0;border-width:0 2px 2px 0;transform:rotate(-45deg);margin-right:.35rem}
      .daifuk-archive .archive-month[open] summary{border-bottom:1px solid #d7e0ee;border-radius:.7rem .7rem 0 0}
      .daifuk-archive .archive-month[open] summary::before{transform:rotate(45deg);margin-top:-.23rem}
      .daifuk-archive .archive-month-count{margin-left:auto;color:#526784;font-size:.85rem;font-weight:500;white-space:nowrap}
      .daifuk-archive .archive-list{margin:0;padding:0 1rem;list-style:none}
      .daifuk-archive .archive-list li + li{border-top:1px solid #e7ebf2}
      .daifuk-archive .archive-list a{display:grid;grid-template-columns:6.4rem minmax(0,1fr);gap:.6rem;align-items:baseline;padding:.82rem 0;color:#152945;text-decoration:none}
      .daifuk-archive .archive-list a:hover .archive-title{text-decoration:underline;text-underline-offset:.18em}
      .daifuk-archive .archive-list time{color:#526784;font-size:.82rem;font-variant-numeric:tabular-nums}
      .daifuk-archive .archive-title{line-height:1.55;overflow-wrap:anywhere}
      .daifuk-archive a:focus-visible,.daifuk-archive summary:focus-visible{outline:2px solid #2456a0;outline-offset:3px}
      @media(max-width:520px){.daifuk-archive .archive-list a{grid-template-columns:1fr;gap:.2rem}}
    </style>
    <?php
} );

get_header();
?>
<div id="content" class="content cf">
  <main id="main" class="main daifuk-archive" aria-labelledby="article-archive-title">
    <header>
      <p class="archive-kicker" lang="en">ARTICLE ARCHIVE</p>
      <h1 id="article-archive-title"><?php echo esc_html( get_the_title( get_queried_object_id() ) ); ?></h1>
      <p class="archive-intro">実験ノート、エッセイ、AI活用ガイドなど、AI実験室の公開記事を新しい順にまとめました。年月を押すと、その月の記事が開きます。</p>
      <p class="archive-total">全<?php echo esc_html( number_format_i18n( count( $archive_query->posts ) ) ); ?>件・公開日順</p>
    </header>
    <?php if ( ! $months ) : ?>
      <p>公開記事はまだありません。</p>
    <?php else : ?>
      <?php foreach ( $months as $key => $articles ) : ?>
        <details class="archive-month"<?php echo $key === array_key_first( $months ) ? ' open' : ''; ?>>
          <summary>
            <span><?php echo esc_html( get_the_date( 'Y年n月', $articles[0] ) ); ?></span>
            <span class="archive-month-count"><?php echo esc_html( number_format_i18n( count( $articles ) ) ); ?>件</span>
          </summary>
          <ul class="archive-list">
            <?php foreach ( $articles as $article ) : ?>
              <li><a href="<?php echo esc_url( get_permalink( $article ) ); ?>">
                <time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $article ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d', $article ) ); ?></time>
                <span class="archive-title"><?php echo esc_html( get_the_title( $article ) ?: '無題' ); ?></span>
              </a></li>
            <?php endforeach; ?>
          </ul>
        </details>
      <?php endforeach; ?>
    <?php endif; ?>
  </main>
</div>
<?php get_footer(); ?>
