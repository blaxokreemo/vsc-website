<?php get_header(); ?>

<div class="content-narrow container-flex full-page-height">
  <div class="tour-dates">
    <div class="content-box tour-header">
      <h1 class="tour-header">Winter 2026 Tour Dates</h1>
    </div>
    <div class="content-box performance-container">
        <h1 class="tour-title">The Continuing Adventures of King Wenceslas</h1>
        <h2 class="tour-subtitle">and his page Edith</h2>

        <div class="performance-table">
          <?php
	  $homepagePerformances = new WP_Query(
 	     array(
   	       'posts_per_page' => -1,
               'post_type' => 'performance',
               'meta_query' => array(
                 'performance_date' => array(
                 'key' => 'date',
                 'compare' => '>=',
                 'value' => '20260901',
                 'type' => 'NUMERIC',
                 ),
               'performance_time' => array(
                 'key' => 'time',
                 'compare' => 'EXISTS',
                 'type' => 'TIME',
                 ),
               ),
               'orderby' => array(
               'performance_date' => 'ASC',
               'performance_time' => 'ASC',
                ),
               )
              );
          while($homepagePerformances->have_posts()) {
            $homepagePerformances->the_post(); 
          
            ?>
            <a href="<?php the_permalink(); ?>" class="performance-link">
            <div class="performance-entry">
              <div class="performance-date">
                <div class="date">
                <?php 
                  $date = get_field('date');
                  $formattedDate = date('l, F j', strtotime($date));
                  echo $formattedDate; ?>
                </div>
                <div class="time">
                <?php
                  $time = get_field('time');
                  echo $time;  
                ?>
                </div>
              </div>  
              <div class="performance-location">
                <div class="venue">
                <?php 
                  $venue = get_field('venue');
                  echo $venue; 
                ?>
                </div>
                <div class="address">
                <?php 
                  $address = get_field('address');
                  echo $address;
                ?>
                </div>
              </div>
            </div>
            </a>

          <?php 
          }
          ?>
                  <div class="content-box the-content">
          <img src="<?php echo get_theme_file_uri('/images/wenceslas-fan.jpg') ?>" alt="wind scene from King Wenceslas" class="content-image">
        </div>

      </div>
          
    </div>
  </div>

  <!-- <div class="poster-box content-box"> -->
    <div>
    <img src="<?php echo get_theme_file_uri('/images/wenceslas-vert.jpg') ?>" alt="poster for King Wenceslas" class="poster-image">
    <br>
    <img src="<?php echo get_theme_file_uri('/images/wenceslas-vert2.jpg') ?>" alt="poster for King Wenceslas" class="poster-image">
    </div>
  <!-- </div> -->

</div>



<?php get_footer(); ?>
