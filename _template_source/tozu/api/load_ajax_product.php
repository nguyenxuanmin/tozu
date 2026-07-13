<div class="paging-product-category paging-product-category-3" data-list="3"></div>
<script type="text/javascript">
    $(document).ready(function() {
        $(".paging-product-category").each(function(){
            var list = $(this).data("list");
            loadPaging("api/product.php?perpage=8&idList="+list,'.paging-product-category-'+list);
        })
    });
</script>