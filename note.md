Instead of the name the datbase recognizes them as a unique ID for both student and candidate

RELATIONSHIP
ONE ELECTION has MANY CANDIDATES
ONE CANDIDATE has MANY VOTES
ONE STUDENT has MANY VOTES (if they vote multiple times for different positions)
ONE STUDENT has ONE CANDIDATE PROFILE (if they run for office)

NOTE
Remember if needed to remove the add_election_id_to_candidates_table if it is not needed actually in order to avoid column duplication and add the election_id in the create candidate migration the comment is on the file
