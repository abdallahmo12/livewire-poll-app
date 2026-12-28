# Feature Specification: Available Polls

**Feature Branch**: `004-available-polls`

**Created**: 2026-12-28

**Status**: Draft

**Input**: User description: "New Feature phase (available-polls) : Requirement : add new livewire Component under create-poll component to show list of polls : each poll will be displayed as the following : poll title list of options and before each one there is Vote btn button that add one vote on this option for that poll and after option name the count of votes that option had for the poll."

## Clarifications

### Session 2026-12-28

- Q: How many times can the same visitor vote on one poll? → A: Unlimited; every press of "Vote" adds one vote.
- Q: How many polls should the "Available Polls" list show at once? → A: Every poll on one page, newest first.
- Q: Should vote counts update on their own while a visitor has the page open and isn't doing anything? → A: No; other visitors' votes and polls appear after the visitor votes, creates a poll, or reloads the page.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Browse Available Polls (Priority: P1)

A visitor opens the application and, below the "Create Poll" form, sees every stored poll with its title, its options, and how many votes each option has.

**Why this priority**: Stored polls are not visible anywhere today. Showing them is useful by itself and is required before anyone can vote.

**Independent Test**: Store two polls with different options and vote counts, open the application, and confirm both appear below the form with the correct titles, options, and counts.

**Acceptance Scenarios**:

1. **Given** a stored poll "Favourite language" with options "PHP" (2 votes) and "Python" (0 votes), **When** a visitor opens the application, **Then** the poll's title is shown below the "Create Poll" form, followed by one row for each option in the order they were created.
2. **Given** an option is listed, **When** the visitor looks at its row, **Then** it shows, from left to right, a "Vote" button, the option name, and the option's vote count, with 0 shown for an option without votes.
3. **Given** several stored polls, **When** the list is shown, **Then** every poll appears once, newest first, with only its own options and counts.
4. **Given** no stored polls, **When** a visitor opens the application, **Then** the message "No polls available yet" is shown in place of the list.

---

### User Story 2 - Vote on an Option (Priority: P2)

The visitor presses "Vote" beside an option, and that option's count goes up by one.

**Why this priority**: Voting is the main action of this phase, but it depends on the list being shown.

**Independent Test**: Press "Vote" beside one option and confirm that exactly one vote is stored for that option and poll, its count rises by one, and all other counts stay the same.

**Acceptance Scenarios**:

1. **Given** "PHP" has 2 votes, **When** the visitor presses "Vote" beside it, **Then** one vote is stored for that option and its poll, and the count shows 3 without a page reload.
2. **Given** several polls and options, **When** the visitor votes on one option, **Then** the counts of all other options, in the same poll and in other polls, are unchanged.
3. **Given** the visitor has already voted, **When** they press "Vote" again on the same or another option, **Then** one more vote is stored for the option pressed.
4. **Given** votes have been cast, **When** the page is reloaded, **Then** the same counts are shown.
5. **Given** the "Create Poll" form contains unsaved values, **When** the visitor votes, **Then** those values stay on the form.

---

### User Story 3 - See a New Poll Immediately (Priority: P3)

After saving a poll with the "Create Poll" form, the visitor sees it in the list below and can vote on it straight away.

**Why this priority**: It connects creating with voting, but reloading the page would also show the new poll.

**Independent Test**: Save a valid poll with the form and confirm it appears at the top of the list, with every count at 0, without a page reload.

**Acceptance Scenarios**:

1. **Given** the list is shown, **When** the visitor saves a valid poll, **Then** it appears at the top of the list with all its options at 0 votes, without a page reload, and the form still shows its "Poll created" message.
2. **Given** the "No polls available yet" message is shown, **When** the visitor saves the first poll, **Then** the message is replaced by that poll.
3. **Given** the form contains invalid values, **When** the visitor presses "Create Poll", **Then** the list is unchanged.

---

### Edge Cases

- Two polls may have the same title, and one poll may have two options with the same name. Each is listed separately and keeps its own count.
- A stored poll without options shows its title and the message "No options available", with no "Vote" button.
- If the option or its poll was removed after the page was opened, pressing "Vote" stores nothing, shows the message "This option is no longer available", and refreshes the list.
- A vote for an option that does not belong to the stated poll is rejected and nothing is stored.
- Votes cast on the same option by several visitors at once are all stored; none are lost.
- Votes and polls added by other visitors appear the next time the list refreshes: after a vote, after a poll is created, or on page reload.
- Long titles and option names wrap within the page width and do not hide the "Vote" button or the count.
- Text such as `<b>PHP</b>` in a title or option name is shown exactly as typed and is not treated as formatting.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The home page MUST show a list of polls under the heading "Available Polls", placed below the "Create Poll" form.
- **FR-002**: The list MUST show every stored poll on one page, ordered from newest to oldest.
- **FR-003**: Each poll MUST show its title, followed by all its options in the order they were created.
- **FR-004**: Each option row MUST show, in this order, a "Vote" button, the option name, and the number of votes stored for that option.
- **FR-005**: Pressing "Vote" MUST store exactly one vote, linked to that option and the poll that owns it.
- **FR-006**: After a vote, the displayed count MUST include the new vote without a full page reload.
- **FR-007**: A visitor MUST be able to vote any number of times, on the same or different options. Each press counts as one vote.
- **FR-008**: The system MUST reject a vote when the option does not exist or does not belong to the stated poll. Nothing MUST be stored, and the visitor MUST see the message "This option is no longer available".
- **FR-009**: A poll saved with the "Create Poll" form MUST appear in the list without a page reload.
- **FR-010**: Voting MUST NOT change or clear values entered in the "Create Poll" form.
- **FR-011**: When there are no polls, the list MUST show "No polls available yet". When a poll has no options, it MUST show "No options available".
- **FR-012**: Automated tests MUST cover the acceptance scenarios, including that each vote is stored for the correct option and poll and that rejected votes are not stored.
- **FR-013**: Existing behaviour of the "Create Poll" form MUST keep working.
- **FR-014**: The list MUST refresh, including votes and polls added by other visitors, after the visitor votes, creates a poll, or reloads the page. It MUST NOT refresh by itself while the visitor is idle.

### Key Entities

- **Poll**: A stored question. It has a title and owns the options shown under it.
- **Option**: One choice in a poll. It has a name and a vote count, which is the number of votes stored for it.
- **Vote**: One press of a "Vote" button. It belongs to one option and to the poll that owns that option. It does not record who voted.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 100% of stored polls and their options appear in the list, and every displayed count equals the number of stored votes when the list is refreshed.
- **SC-002**: 100% of accepted votes increase the chosen option's count by exactly one and change no other count.
- **SC-003**: 100% of rejected votes store nothing.
- **SC-004**: The updated count is visible within 1 second of pressing "Vote", and a new poll within 1 second of being saved, under normal local conditions.
- **SC-005**: A first-time visitor can find a poll and vote on it in under 15 seconds without instructions.
- **SC-006**: Every acceptance scenario that can be automated has a passing test, and all tests from earlier phases still pass.

## Assumptions

- Vote counts show the number of presses, not the number of people, because repeat voting is unlimited. Limiting votes per visitor is out of scope.
- No sign-in is required to view polls or vote, as in the previous phases.
- The "Available Polls" heading, the wording of messages, and showing new polls without a reload are chosen defaults, because the request does not specify them.
- Paging, searching, and filtering are out of scope, as are editing or deleting polls, removing or changing votes, percentages, and closing polls.
- The stored poll, option, and vote records from `001-poll-option-vote-models` are reused without changing their structure.
- This phase replaces the exclusion of listing and voting in the `003-save-validated-poll` specification. The rest of that specification still applies.
- Implementation constraint given by the request, to be carried into planning: the list is a new Livewire component placed under the existing `create-poll` component.
- Project constitution constraints apply: no custom JavaScript, and the acceptance scenarios are covered by automated tests.
