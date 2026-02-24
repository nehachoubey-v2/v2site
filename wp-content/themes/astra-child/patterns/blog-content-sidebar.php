<?php
/**
 * Title: Blog Style Content + Sidebar
 * Slug: astra-child/blog-content-sidebar
 * Categories: posts
 */
?>

<!-- wp:columns {"className":"RightSiderail--root"} -->
<div class="wp-block-columns">
    <!-- wp:column {"width":"70%"} -->
    <div class="wp-block-column" style="flex-basis:70%">
        <!-- wp:paragraph -->
        <p>Write your intro paragraph here.</p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":2} -->
        <h2>Section Heading</h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p>Paragraph content goes here.</p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":2} -->
        <h2>Another Section</h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p>More details and explanation.</p>
        <!-- /wp:paragraph -->

        <!-- wp:list -->
        <ul>
            <li>Point 1</li>
            <li>Point 2</li>
            <li>Point 3</li>
        </ul>
        <!-- /wp:list -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"width":"30%"} -->
    <div class="wp-block-column" style="flex-basis:30%">
        <!-- wp:group {"className":"inner-siderail"} -->
        <div class="wp-block-group inner-siderail">
            <!-- wp:heading {"level":4} -->
            <h4>In This Article</h4>
            <!-- /wp:heading -->

            <!-- wp:list -->
            <ul>
                <li>Section One</li>
                <li>Section Two</li>
                <li>Section Three</li>
            </ul>
            <!-- /wp:list -->

            <!-- wp:paragraph -->
            <p><strong>Tip:</strong> Replace this with your TOC or CTA.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:column -->
</div>
<!-- /wp:columns -->
