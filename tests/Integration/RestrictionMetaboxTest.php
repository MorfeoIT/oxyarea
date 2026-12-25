<?php
/**
 * The box that says who may read a page.
 *
 * @package OxyArea
 */

declare(strict_types=1);

namespace OxyArea\Tests\Integration;

use OxyArea\Access\Assignment;
use OxyArea\Access\ProtectedResource;
use OxyArea\Access\Subject;
use OxyArea\Access\SubjectCodec;
use OxyArea\Admin\RestrictionMetabox;
use OxyArea\Content\Restrictions;
use OxyArea\Persistence\AssignmentRepository;
use OxyArea\Tests\Support\CastTestCase;

/**
 * One choice is marked, and it is the right one.
 *
 * Both used to be, because an array was handed to `checked()`, which compares
 * strings. The browser kept the last one and hid it; the log did not.
 */
final class RestrictionMetaboxTest extends CastTestCase {

	public function test_a_public_page_marks_everybody(): void {
		$this->assertSame( array( '0' ), $this->marked( self::factory()->post->create() ) );
	}

	public function test_a_restricted_page_marks_only_these_people(): void {
		$page = self::factory()->post->create();

		( new AssignmentRepository() )->replace_for_resource(
			ProtectedResource::post( $page ),
			array( new Assignment( Subject::role( 'subscriber' ), Assignment::ALLOW, 10 ) )
		);

		$this->assertSame( array( '1' ), $this->marked( $page ) );
	}

	/**
	 * The values of the radio buttons drawn as marked.
	 *
	 * @param int $page The page.
	 * @return list<string>
	 */
	private function marked( int $page ): array {
		$assignments = new AssignmentRepository();
		$box         = new RestrictionMetabox( $assignments, new Restrictions( $assignments ), new SubjectCodec() );

		ob_start();
		$box->render( get_post( $page ) );
		$html = (string) ob_get_clean();

		preg_match_all( '/name="oxyarea_restrict" value="([01])"[^>]*checked/', $html, $found );

		return $found[1];
	}
}
