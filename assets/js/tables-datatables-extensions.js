"use strict";

$(function () {
	var s = $(".dt-select-table"); // Category & Subcategory tables

	// Select table (static data, search + pagination + sort)
	if (s.length && !$.fn.DataTable.isDataTable(s)) {
		s.DataTable({
			paging: true,
			searching: true,
			ordering: true,
			lengthMenu: [5, 10, 25, 50, 100],
			pageLength: 10,
			language: {
				search: "Search:",
				lengthMenu: "Show _MENU_ entries",
				info: "Showing _START_ to _END_ of _TOTAL_ entries",
				paginate: {
					first: "First",
					last: "Last",
					next: "Next",
					previous: "Previous",
				},
			},
		});
	}
});
