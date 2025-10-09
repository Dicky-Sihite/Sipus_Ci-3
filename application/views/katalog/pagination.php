<?php if (!empty($pagination_data)): ?>
<?php 
    $current_page = $pagination_data['current_page'];
    $total_pages = $pagination_data['total_pages'];
    $start_page = isset($pagination_data['start_page']) ? $pagination_data['start_page'] : max(1, $current_page - 2);
    $end_page = isset($pagination_data['end_page']) ? $pagination_data['end_page'] : min($total_pages, $current_page + 2);
    $base_url = $pagination_data['base_url'];
    $query_params = $pagination_data['query_params'];

    // Build query string
    $query_string = '';
    if (!empty($query_params)) {
        $query_string = '?' . http_build_query($query_params);
        $separator = '&';
    } else {
        $separator = '?';
    }
?>

<nav>
    <ul class="pagination justify-content-center">
        <!-- First Button - Always Show -->
        <li class="page-item<?php echo ($current_page <= 1) ? ' disabled' : ''; ?>">
            <?php if ($current_page > 1): ?>
                <a class="page-link" href="<?php echo $base_url . $query_string . ($separator == '?' ? '?page=1' : '&page=1'); ?>">«</a>
            <?php else: ?>
                <span class="page-link">«</span>
            <?php endif; ?>
        </li>

        <!-- Previous Button - Always Show -->
        <li class="page-item<?php echo ($current_page <= 1) ? ' disabled' : ''; ?>">
            <?php if ($current_page > 1): ?>
                <a class="page-link" href="<?php echo $base_url . $query_string . $separator . 'page=' . ($current_page - 1); ?>">‹</a>
            <?php else: ?>
                <span class="page-link">‹</span>
            <?php endif; ?>
        </li>

        <!-- Page Numbers -->
        <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
            <li class="page-item<?php echo ($i == $current_page) ? ' active' : ''; ?>">
                <?php if ($i == $current_page): ?>
                    <span class="page-link"><?php echo $i; ?></span>
                <?php else: ?>
                    <a class="page-link" href="<?php echo $base_url . $query_string . $separator . 'page=' . $i; ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            </li>
        <?php endfor; ?>

        <!-- Next Button - Always Show -->
        <li class="page-item<?php echo ($current_page >= $total_pages) ? ' disabled' : ''; ?>">
            <?php if ($current_page < $total_pages): ?>
                <a class="page-link" href="<?php echo $base_url . $query_string . $separator . 'page=' . ($current_page + 1); ?>">›</a>
            <?php else: ?>
                <span class="page-link">›</span>
            <?php endif; ?>
        </li>

        <!-- Last Button - Always Show -->
        <li class="page-item<?php echo ($current_page >= $total_pages) ? ' disabled' : ''; ?>">
            <?php if ($current_page < $total_pages): ?>
                <a class="page-link" href="<?php echo $base_url . $query_string . $separator . 'page=' . $total_pages; ?>">»</a>
            <?php else: ?>
                <span class="page-link">»</span>
            <?php endif; ?>
        </li>
    </ul>
</nav>
<?php endif; ?>
