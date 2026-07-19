$(document).ready(function () {

    /*
     * Generate canonical name for blog title
     */
     
	
    $('#cources-title').keyup(function () {
      
        var name = slug($(this).val());
        $('#cources-canonical_name').val(name);
    });
    $('#blog-title').keyup(function () {
      
        var name = slug($(this).val());
        $('#blog-canonical_name').val(name);
    });
     $('#careers-job_title').keyup(function () {
      
        var name = slug($(this).val());
        $('#careers-canonical_name').val(name);
    });
         $('#expertise-title').keyup(function () {
      
        var name = slug($(this).val());
        $('#expertise-canonical_name').val(name);
    });
  
    
   

});
var slug = function (str) {
    var $slug = '';
    var trimmed = $.trim(str);
    $slug = trimmed.replace(/[^a-z0-9-]/gi, '-').
            replace(/-+/g, '-').
            replace(/^-|-$/g, '');
    return $slug.toLowerCase();
}


