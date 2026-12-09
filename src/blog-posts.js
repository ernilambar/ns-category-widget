'use strict';

document.addEventListener( 'DOMContentLoaded', function () {
	const generateList = ( data, settings ) => {
		const list = document.createElement( settings.list_type );

		data.forEach( function ( item ) {
			const listItem = document.createElement( 'li' );
			const link = document.createElement( 'a' );

			link.href = item.url;
			link.target = '_blank';
			link.textContent = item.title;

			listItem.appendChild( link );
			list.appendChild( listItem );
		} );

		return list;
	};

	const nscwBlogPosts = ( args ) => {
		const defaultArgs = {
			api: '',
			selector: '#blog-list',
			action: 'blog_posts',
			nonce: '',
			loading_text: 'Loading...',
			list_type: 'ul',
		};

		const settings = { ...defaultArgs, ...args };

		if ( ! settings.api ) {
			return;
		}

		const targetSelector = document.querySelector( settings.selector );

		if ( ! targetSelector ) {
			return;
		}

		const formData = new FormData();

		formData.append( 'action', settings.action );
		formData.append( 'nonce', settings.nonce );

		targetSelector.textContent = settings.loading_text;

		fetch( settings.api, {
			method: 'POST',
			body: formData,
		} )
			.then( ( res ) => res.json() )
			.then( ( rawData ) => {
				targetSelector.innerHTML = '';

				if ( rawData.success && rawData.data.length ) {
					targetSelector.appendChild(
						generateList( rawData.data, settings )
					);
				}
			} )
			.catch( ( err ) => {
				console.log( err );
				targetSelector.innerHTML = '';
			} );
	};

	nscwBlogPosts( {
		api: ajaxurl,
		selector: '.ns-blog-list',
		action: 'nscw_nsbl_get_posts',
		nonce: nscwSettings.nonce,
	} );
} );
