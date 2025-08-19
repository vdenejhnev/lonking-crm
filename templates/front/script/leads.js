(function($) {
  	const LeadsList = function(options) {
		this.options = options;

		for (const method in DataTable) {
			LeadsList.prototype[method] = DataTable[method];
		};

		this.cards = {
			addLead: options.addLeadForm.clone(true),
			editLead: options.editLeadForm.clone(true)
		}
		
		options.addLeadForm.remove();
		options.editLeadForm.remove();

		this.init();
		this.setHandlers();
	};

	LeadsList.prototype.load = function(callback) {
		$.post(
			'/ajax/front/leads.php', 
      		{
		  		action: 'list-leads',
		  		limit: this.options.limit,
		  		page: this.options.page,
		  		filter_dealer_id: $('input[name=dealer_id]', this.options.recordsContainer).val(),
		  		filter_status: $('.filter-status', this.options.recordsContainer).data('val'),
		  		filter_id: $('input[name=id]', this.options.recordsContainer).val(),
		  		filter_inn: $('input[name=inn]', this.options.recordsContainer).val(),
		  		filter_company_name: $('input[name=company_name]', this.options.recordsContainer).val(),
		  		filter_phone: $('input[name=phone]', this.options.recordsContainer).val(),
		  		filter_email: $('input[name=email]', this.options.recordsContainer).val(),
		  		filter_inn_sort: $('.inn-sort').data('sort'),
		  		filter_date_sort: $('.date-sort').data('sort'),
		  		filter_leads_from: $('input[name=leads_from]').val(),
		  		filter_leads_to: $('input[name=leads_to]').val(),
		  	}, 
			function(response) {
		  		if ('errors' in response && response.errors.length) {
		  			alert(response.errors.map(error => error.error).join("\n"));
		  		}

		  		if ('leads' in response) {
		  			response.records = response.leads;
		  			callback(response);
		  		}
		  	}, 
      		'json'
    	);
	};

	LeadsList.prototype.makeTableRow = function(lead) {
		if (lead.phones.length == 1) {
			lead.lead_phone = lead.phones[0].value;
		} else if (lead.phones.length > 1) {
			lead.lead_phone = '<ul class="lead-phones-list">';

			lead.phones.forEach((item, index) => {
				if (index == 0) {
					lead.lead_phone += '<li class="first-phone">' + item.value + '</li>';
				} else {
					lead.lead_phone += '<li>' + item.value + '</li>';
				}
			});

			lead.lead_phone += '</ul>';
		}
    
		if (lead.emails.length == 1) {
			lead.lead_email = lead.emails[0].value;
		} else if (lead.emails.length > 1) {
			lead.lead_email = '<ul class="lead-emails-list">';

			lead.emails.forEach((item, index) => {
				if (index == 0) {
					lead.lead_email += '<li class="first-email">' + item.value + '</li>';
				} else {
					lead.lead_email  += '<li>' + item.value + '</li>';
				}
			});

			lead.lead_email += '</ul>';
		}

		if (lead.updated_at == null) {
			lead.updated_at = lead.created_at;
		}

		return $('<tr>')
			.data('id', lead.id)
			.append($('<td>').html('<div class="status-color" style="background-color:' + LEAD_STATUSES[lead.status]?.color + ';"></div>' + LEAD_STATUSES[lead.status]?.name))
			.append($('<td>').text(this.formatLeadId(lead.id)))
			.append($('<td>').text(lead.inn))
			.append($('<td>').text(lead.company_name))
			.append($('<td>').html(lead.lead_phone))
			.append($('<td>').html(lead.lead_email))
			.append($('<td>').text(lead.created_at))
			.append($('<td>').text(lead.inn_added_at))
			.append($('<td>').text(lead.updated_at));
	};

	LeadsList.prototype.onRowClick = function(event) {
		const row = $(event.currentTarget);
		const id = row.data('id');
		const card = this.options.leadCard;

		$('.collisions tbody').children().remove();

		$.post('/ajax/front/leads.php', 
			{
				action: 'get-lead',
				id: id
			}, 
			(response) => {
				if ('errors' in response && response.errors.length) {
					alert(response.errors.map(error => error.error)).join("\n");
					return;
				} else if (response != null && response.lead != null) {
					const lead = response.lead;
					var comment = lead.comment;

					$('.done-lead', card).css('display', 'none');
					$('.approved-lead-label').css('display', 'none')
					$('.lead-card-save_btn', card).css('background', '#CBCBCB');
					$('.edit', card).data('lead', id);
					$('.id', card).text(this.formatLeadId(id));
					$('.status', card).html('<div class="status-color" style="background-color:' + LEAD_STATUSES[lead.status]?.color + ';"></div>' + LEAD_STATUSES[lead.status]?.name);
					$('.datetime', card).text(lead.created_at);

					if (lead.approved == 0) {
						$('[data-name="approved"]').removeClass('approved');
						$('[data-name="approved"]').addClass('not-approved');
						$('[data-name="approved"]').html('Ждет одобрения админом');
					} else {
						$('[data-name="approved"]').removeClass('not-approved');
						$('[data-name="approved"]').addClass('approved');
						$('[data-name="approved"]').html('<img src="/img/check-approved.svg">' + lead.approved_date);
					}

					$('[data-field="inn"]', card).text(lead.inn);
					$('[data-field="inn_added_at"]', card).text(lead.inn_added_at);
					$('[data-field="company_name"]', card).text(lead.company_name);
					$('[data-field="city"]', card).text(lead.city);
					$('[data-field="name"]', card).text(lead.name);
					$('[data-field="comment"]', card).val(lead.comment);
					$('[data-field="phone"]', card).text(lead.phones.length > 0 ? lead.phones[0].value : '');
					$('[data-field="email"]', card).text(lead.emails.length > 0 ? lead.emails[0].value : '');
				
					$.post('/ajax/front/leads.php', 
						{
							action: 'get-intersections-lead',
							lead_id: id
						}, 
						(response) => {
							$('.collisions tbody').children().remove();

							response.forEach((item, index) => {
								if (index == 0) {
									$('.collisions tbody').append($('<tr>').html(
										'<td>Пересечения</td>'+
										'<td class="inserection-lead" data-id="' + item.id + '" data-type="' + item.type + '">' + this.formatLeadId(item.recurring_lead) + '</td>'+
										'<td>' + item.fields + '</td>'
									));
								} else {
									$('.collisions tbody').append($('<tr>').html(
										'<td></td>'+
										'<td class="inserection-lead" data-id="' + item.id + '" data-type="' + item.type + '">' + this.formatLeadId(item.recurring_lead) + '</td>'+
										'<td>' + item.fields + '</td>'
									));
								}
							});

							$('.inserection-lead').on('click', (event) => {
								const inserection = $(event.target);

								$.post('/ajax/front/leads.php', 
									{
										action: 'get-notification-by-id',
										id: inserection.data('id')
									}, 
									(response) => {
										popup.close();

										if (inserection.data('type') == 'reference') {
											const popupInserection = new Popup({
												title: 'Пересечение',
												content: $('.reference-card')
											});

											$.post('/ajax/front/leads.php', 
												{
													action: 'get-lead',
													id: response.recurring_lead
												}, 
												(recurring_lead) => {
													recurring_lead = recurring_lead.lead;
													$('.lead-id', '.reference-card').text(this.formatLeadId(response.lead));
													$('.notification-descr', '.reference-card').text(this.formatLeadId(recurring_lead.id) + ' от ' + recurring_lead.created_at + ' ' + recurring_lead.name + ' ' + recurring_lead.phone);
													$('.intersection-field', '.reference-card').text(response.fields);
												}, 
												'json'
											);

											popupInserection.show();
										}
										if (inserection.data('type') == 'coincidence') {
											const popupInserection = new Popup({
												title: 'Пересечение',
												content: $('.coincidence-card')
											});

											$.post('/ajax/front/leads.php', 
												{
													action: 'get-lead',
													id: response.recurring_lead
												}, 
												(recurring_lead) => {
													recurring_lead = recurring_lead.lead;
													$('.lead-id', '.coincidence-card').text(this.formatLeadId(response.lead));
													$('.notification-descr', '.coincidence-card').text(this.formatLeadId(recurring_lead.id) + ' от ' + recurring_lead.created_at + ' ' + recurring_lead.name + ' ' + recurring_lead.phone);
													$('.intersection-field', '.coincidence-card').text(response.fields);
												}, 
												'json'
											);

											popupInserection.show();
										}		
									}, 
									'json'
								);
							});
						}, 
						'json'
					);

					$('[data-field="comment"]', card).off();
					$('.lead-card-save_btn', card).off();
					$('.edit', card).off();
					$('.delete', card).off();
					
					$('[data-field="comment"]', card).on('input', (event) => {
						comment = event.target.value;
						$('.lead-card-save_btn').css('background', '#E86C42');
					});

					$('.lead-card-save_btn', card).on('click', () => {
						$.post('/ajax/front/leads.php', 
							{
								action: 'update-lead-comment',
								id: id,
								comment: comment,
							}, 
							() => {}, 
							'json'
						);
			
						$('.lead-card-save_btn').css('background', '#CBCBCB');
					});

					$('.edit').click(() => {
						popup.close();
						this.editLead(lead);
					});

					$('.delete').on('click', () => {
						popup.close();
						this.deleteLead(lead);
					});

					const popup = new Popup({
						content: card
					});

					popup.show();
				} else {
					alert('Данные лида не получены');
				}
			}, 
			'json'
		);
	};

	LeadsList.prototype.addLead = function(lead) {
		const popup_add_lead = new Popup({
			title: 'Новый лид',
			content: this.cards.addLead
		});

		popup_add_lead.show();

		[1, 2, 3].forEach((item) => {
			$('[name="phone' + item + '"]', popup_add_lead.root).mask(
				'+7 (999) 999-99-99', 
				{
					autoclear: false
				}
			);
		});			

		$('.search-company-btn', popup_add_lead.root).on('click', (event) => {
			event.preventDefault();

			$('[name=company_name]', popup_add_lead.root).val(getCompanyName($('input[name=inn]', popup_add_lead.root).val()));
		});

		$('.open-field', popup_add_lead.root).on('click', (event) => {
			const action_field_button = $(event.target);

			if (action_field_button.data('type') == 'open') {
				$('[data-action-form-field="' + action_field_button.data('field') + '"]', popup_add_lead.root).css('display', 'table-row');
				$('[data-form-field="' + action_field_button.data('open-field') + '"]', popup_add_lead.root).css('visibility', 'hidden');

				action_field_button.text('-');
				action_field_button.data('type', 'close');
			} else if (action_field_button.data('type') == 'close') {
				$('[data-action-form-field="' + action_field_button.data('field') + '"]', popup_add_lead.root).css('display', 'none');
				$('[data-form-field="' + action_field_button.data('open-field') + '"]', popup_add_lead.root).css('visibility', 'visible');

				action_field_button.text('+');
				action_field_button.data('type', 'open');
			}
		});

		$('.add-lead-form', popup_add_lead.root).on('submit', (event) => {
			event.preventDefault();
			$('.add-lead-data', popup_add_lead).attr('disabled', 'disabled');

			$.post('/ajax/front/leads.php', 
      			$(event.currentTarget).serialize(), 
      			(response) => {
					if (response != null) {
						if ("errors" in response) {
							response.errors.forEach(item => {
								alert(item.error);
							});
						}  else {
							this.refresh();
							$('.popup-root').remove();
						}
					} else {
						alert('Сервер не ответил');
					}
			  	}, 
      			'json'
    		);
		});
	};

	LeadsList.prototype.editLead = function(lead) {
		const popup_edit_lead = new Popup({
			content: this.cards.editLead
		});

		popup_edit_lead.show();

		$('[name="id"]', popup_edit_lead.root).val(lead.id);
		$('[data-field="id"]', popup_edit_lead.root).text(this.formatLeadId(lead.id));
		$('.status', popup_edit_lead.root).html(
			'<div class="status-color" style="background-color:' + LEAD_STATUSES[lead.status]?.color + ';"></div>' + LEAD_STATUSES[lead.status]?.name
		);
		$('.datetime', popup_edit_lead.root).text(lead.created_at);
		$('[name="city"]', popup_edit_lead.root).val(lead.city);
		$('[name="name"]', popup_edit_lead.root).val(lead.name);
		$('[name="comment"]', popup_edit_lead.root).val(lead.comment);

		if (lead.inn_added_at == null) {
			$('.company-name-field').html(
				'<input type="text" name="company_name" value="" readonly/>'
			);
			$('.inn-field', popup_edit_lead.root).html(
				'<input type="text" name="inn" value="" />'+
				'<button class="search-company-btn"></button>'
			);
		} else {
			$('.inn-field', popup_edit_lead.root).html(
				lead.inn +
				'<input type="hidden" name="inn" value="' + lead.inn + '"/>'
			);
			$('.company-name-field', popup_edit_lead.root).html(
				lead.company_name +
				'<input type="hidden" name="company_name" value="' + lead.company_name + '"/>'
			);
		}

		[1, 2, 3].forEach((item) => {
			$('[name="phone' + item + '"]', popup_edit_lead.root).mask(
				'+7 (999) 999-99-99', 
				{
					autoclear: false
				}
			);
		});			

		lead.phones.forEach((item, index) => {
			$('[name="phone' + (index + 1) + '"]', popup_edit_lead.root).val(item.value);
		});

		lead.emails.forEach((item, index) => {
			$('[name="email' + (index + 1) + '"]', popup_edit_lead.root).val(item.value);
		});

		$('.search-company-btn', popup_edit_lead.root).on('click', (event) => {
			event.preventDefault();

			$('[name=company_name]', popup_edit_lead.root).val(getCompanyName($('input[name=inn]', popup_edit_lead.root).val()));
		});

		$('.open-field', popup_edit_lead.root).on('click', (event) => {
			const action_field_button = $(event.target);

			if (action_field_button.data('type') == 'open') {
				$('[data-action-form-field="' + action_field_button.data('form-field') + '"]', popup_edit_lead.root).css('display', 'table-row');
				$('[data-form-field="' + action_field_button.data('open-field-item') + '"]', popup_edit_lead.root).css('visibility', 'hidden');

				action_field_button.text('-');
				action_field_button.data('type', 'close');
			} else if (action_field_button.data('type') == 'close') {
				$('[data-action-form-field="' + action_field_button.data('form-field') + '"]', popup_edit_lead.root).css('display', 'none');
				$('[data-form-field="' + action_field_button.data('open-field-item') + '"]', popup_edit_lead.root).css('visibility', 'visible');

				action_field_button.text('+');
				action_field_button.data('type', 'open');
			}
		});

		$('.edit-lead-form', popup_edit_lead.root).on('submit', (event) => {
			event.preventDefault();	

			$.post(
				'/ajax/front/leads.php', 
				$(event.currentTarget).serialize(),
				(response) => {
					if ('errors' in response) {
						alert(data.errors.map(error => error.error)).join("\n");
					} else {
						this.refresh();
						popup_edit_lead.close();
					}
				}, 
				'json'
			);
		});
	};

	LeadsList.prototype.deleteLead = function(lead) {
		$('.popup-root').remove();
    
		const popup_delete_lead = new Popup({
			content: this.options.deleteLead
		});

		$('[data-field="id"]').text(this.formatLeadId(lead.id));

		popup_delete_lead.show();

		$('.button-danger', popup_delete_lead.root).on('click', () => {
			$.post('/ajax/front/leads.php', 
        		{
				  action: 'delete-lead',
				  id: lead.id
			 	}, 
        		(response) => {
					this.refresh();
					popup_delete_lead.close();

				  	$.post('/ajax/front/notification.php', 
            			{
				    		action: 'delete_notification',
				    		options: {
				    			0: ['lead', lead.id]
				    		}
				    	}, 
            			() => {
							// TODO посмотреть удаление notification
				    		// this.refresh();
							// console.log(this);
							// $('.popup-root').remove();
				    	}, 
            			'json'
          			);
			  	}, 
        		'json'
      		);
		});

		$('.close-cross').on('click', function() {
			popupDeleteLead.close();
		});

		$('.button-success').on('click', function() {
			popupDeleteLead.close();
		});
	};

	LeadsList.prototype.setHandlers = function() {
		$('#add-lead').on('click', () => {
			this.addLead();
		});
	}

	LeadsList.prototype.formatLeadId = function(id) {
		return '#' + ('0'.repeat(6 - ('' + id).length)) + id;
	};

	$(document).ready(function() {
		$('.custom-select').customSelect();

		const leadsList = new LeadsList({
			leadCard: $('.lead-card'),
			addLeadForm: $('.add-lead-form'),
			deleteLead: $('.delete-lead-open'),
			editLeadForm: $('.edit-lead-form'),
			filter: $('.data-table-filter'),
			limit: 100,
			page: 1,
			pagerContainer: $('.pager'),
			recordsContainer: $('.data-table')
		});
	});	
})(jQuery)


	// LeadsList.prototype.onAddFormSubmit = function(event) {
	// 	$('.add-lead-data').attr('disabled', 'disabled');

	// 	$.post('/ajax/front/leads.php', 
    //   		$(event.currentTarget).serialize(), 
    //   		(response) => {
	// 			if (response != null) {
	// 				if ("errors" in response) {
	// 					response.errors.forEach(item => {
	// 						alert(item.error);
	// 					});
	// 				}  else {
	// 					this.refresh();
	// 					$('.popup-root').remove();
	// 				}
	// 			} else {
	// 				alert('Сервер не ответил');
	// 			}
	// 	  	}, 
    //   		'json'
    // 	);
	// };