$(function() {
  jQuery(".views .icon-assimilated-image").click(function(){
    sizes = $(this).data("sizes");
    regex = /-([^-]*)\./gm;
    regexResult = regex.exec($('#theMainImage').attr("src"));
    sizesString = ["2small", "xsmall", "small", "medium", "large", "xlarge", "xxlarge", "3xlarge", "4xlarge"]

    sizeAvailable = $("map").length;
    if ($("map").length >= 1) {
      size = sizesString[sizeAvailable - 1]
    } else {
      size = "xxlarge";
    }

    if (regexResult != null) {
      if (regexResult.length >= 2) {
        reductors = {"2s":"2small", "xs" : "xsmall","sm":"small", "me":"medium", "la":"large", "xl":"xlarge", "xx":"xxlarge", "3x":"3xlarge", "4x":"4xlarge"}
        if (reductors[regexResult[1]] != undefined)
          size = reductors[regexResult[1]];
      }
    }
    if (typeof changeImgSrc !== "undefined") {
      changeImgSrc(sizes[size],size,size)
    } else {
      $("#theMainImage").attr("src", sizes[size]);
    }
  });
});
