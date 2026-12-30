@javascript @theme @theme_boosted
Feature: Welcome message on Boosted
  To be welcome in moodle
  As a User
  I need to see a welcome message on the first page

  @accessibility
  Scenario: Login and be welcomed on the homepage
    Given the following config values are set as admin:
      | defaulthomepage | 0 |
    When I log in as "admin"
    # The Boosted site home has no page header, so no welcome message: only a heading for screen readers.
    Then "//h1[contains(., 'Acceptance test site')]" "xpath_element" should exist
    And the page should meet accessibility standards with "best-practice" extra tests

  @accessibility
  Scenario: Login and be welcomed on the dashboard
    Given the following config values are set as admin:
      | defaulthomepage | 1 |
    When I log in as "admin"
    Then I should see "Welcome, Admin!" in the "page-header" "region"
    And I reload the page
    And I should not see "Welcome, Admin!" in the "page-header" "region"
    And the page should meet accessibility standards with "best-practice" extra tests

  @accessibility
  Scenario: Login and be welcomed on the my courses page
    Given the following config values are set as admin:
      | defaulthomepage | 3 |
    When I log in as "admin"
    Then I should see "Welcome, Admin!" in the "page-header" "region"
    And I reload the page
    And I should not see "Welcome, Admin!" in the "page-header" "region"
    And the page should meet accessibility standards
