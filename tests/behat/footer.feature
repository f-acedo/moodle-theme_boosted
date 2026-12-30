@theme @theme_boosted
Feature: Boosted page footer
  In order to find the site information and links
  As a user
  I need to see the footer configured in the Boosted theme settings

  Background:
    Given the following config values are set as admin:
      | footerblocktitle1   | About us                                  | theme_boosted |
      | footerblockcontent1 | We are a test site                        | theme_boosted |
      | footerblocktitle2   | Contact                                   | theme_boosted |
      | footerblockcontent2 | Write to us                               | theme_boosted |
      | footnote            | Boosted footnote                          | theme_boosted |
      | socialiconslist     | https://example.com/social\|Example social\|fa-globe | theme_boosted |

  Scenario: Visitors see the footer blocks, the footnote and the social icons
    When I am on site homepage
    Then I should see "About us" in the "page-footer" "region"
    And I should see "We are a test site" in the "page-footer" "region"
    And I should see "Contact" in the "page-footer" "region"
    And I should see "Write to us" in the "page-footer" "region"
    And I should see "Boosted footnote" in the "page-footer" "region"
    And "Example social" "link" should exist in the "page-footer" "region"

  Scenario: Visitors see the footer on the login page
    When I visit "/login/index.php"
    Then I should see "About us" in the "page-footer" "region"
    And I should see "Boosted footnote" in the "page-footer" "region"
    And "Example social" "link" should exist in the "page-footer" "region"

  Scenario: Logged in users see the footer on course pages
    Given the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    When I am on the "Course 1" course page logged in as admin
    Then I should see "About us" in the "page-footer" "region"
    And I should see "Boosted footnote" in the "page-footer" "region"

  # Boost shows the policies link inside its footer popover; Boosted shows its footer always.
  @javascript @accessibility
  Scenario: Checking the policies link in the footer
    Given the following config values are set as admin:
      | sitepolicyhandler | tool_policy |
    And the following policies exist:
      | Name             | Revision | Content    | Summary     | Status |
      | This site policy |          | full text2 | short text2 | active |
    And I am on site homepage
    And I click on "Continue" "link"
    # The policies notice fades out for 0.2 seconds: checked meanwhile, its contrast fails.
    And I wait "1" seconds
    Then I should see "Policies" in the "page-footer" "region"
    # Boosted hides this link: it is in the user profile too.
    And I should not see "Data retention summary" in the "page-footer" "region"
    And the page should meet accessibility standards with "best-practice" extra tests
