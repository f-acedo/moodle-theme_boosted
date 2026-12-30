@theme @theme_boosted
Feature: Boosted site home
  In order to welcome visitors
  As an admin
  I need the site home to show the content configured in the Boosted theme settings

  Background:
    Given the following config values are set as admin:
      | defaulthomepage | 0 |

  Scenario: Visitors can open the site home with the default settings
    When I am on site homepage
    Then "body.pagelayout-frontpage" "css_element" should exist
    # In the page content and not in the navbar, where narrow screens hide the site name.
    And "#region-main h1" "css_element" should exist
    And "#info-blocks .info-block-1" "css_element" should not exist

  Scenario: Visitors see the info blocks set in the theme settings
    Given the following config values are set as admin:
      | infoblockslayout  | 2                  | theme_boosted |
      | infoblockcontent1 | First info block   | theme_boosted |
      | infoblockcontent2 | Second info block  | theme_boosted |
    When I am on site homepage
    Then I should see "First info block" in the "#info-blocks" "css_element"
    And I should see "Second info block" in the "#info-blocks" "css_element"

  Scenario: Visitors do not see the info blocks above the number set, even if they keep their content
    Given the following config values are set as admin:
      | infoblockslayout  | 1                  | theme_boosted |
      | infoblockcontent1 | First info block   | theme_boosted |
      | infoblockcontent2 | Second info block  | theme_boosted |
    When I am on site homepage
    Then I should see "First info block" in the "#info-blocks" "css_element"
    And I should not see "Second info block" in the "#info-blocks" "css_element"

  Scenario: Logged in users can open the site home
    When I log in as "admin"
    And I am on site homepage
    Then "body.pagelayout-frontpage" "css_element" should exist
